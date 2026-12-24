<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderVerification;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;

class BlindOtpService
{
    public function __construct(
        protected SmsService $smsService
    ) {}

    /**
     * Generate a 6-digit OTP, store ONLY its hash in order_verifications,
     * and dispatch the raw OTP strictly via SMS to the recipient.
     * The raw OTP is never stored in DB and never exposed to distributors.
     */
    public function issueOtp(Order $order): OrderVerification
    {
        $rawOtp = (string) random_int(100000, 999999);
        $ttlMinutes = (int) Setting::getValue('otp_ttl_minutes', 1440);

        $verification = DB::transaction(function () use ($order, $rawOtp, $ttlMinutes) {
            return OrderVerification::query()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'otp_hash' => Hash::make($rawOtp),
                    'otp_sent_at' => now(),
                    'otp_expires_at' => now()->addMinutes($ttlMinutes),
                    'attempts_count' => 0,
                    'locked_until' => null,
                    'verification_method' => 'pending',
                ]
            );
        });

        $recipientPhone = $order->resolveRecipientPhoneForSms();
        if ($recipientPhone) {
            $messageId = $this->smsService->sendBlindOtp($recipientPhone, $order->order_number, $rawOtp);
            $verification->update(['sms_provider_message_id' => $messageId]);
        }

        return $verification->fresh();
    }

    /**
     * Blind verification: distributor enters the OTP provided by recipient at handover.
     * Protected by both RateLimiter and DB-level lockout.
     *
     * @return array{success: bool, message: string, verification?: OrderVerification}
     */
    public function verifyOtp(Order $order, string $inputOtp, User $distributor): array
    {
        $cleanOtp = preg_replace('/\D+/', '', trim($inputOtp));
        $rateKey = "blind-otp:order:{$order->id}:dist:{$distributor->id}";
        $maxAttempts = (int) Setting::getValue('otp_max_attempts', 5);
        $lockoutMinutes = (int) Setting::getValue('otp_lockout_minutes', 30);

        if (RateLimiter::tooManyAttempts($rateKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return [
                'success' => false,
                'message' => app()->getLocale() === 'ar'
                    ? "تم تجاوز الحد المسموح للمحاولات. يرجى الانتظار {$seconds} ثانية."
                    : "Too many attempts. Please wait {$seconds} seconds.",
            ];
        }

        return DB::transaction(function () use ($order, $cleanOtp, $distributor, $rateKey, $maxAttempts, $lockoutMinutes) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            /** @var OrderVerification|null $verification */
            $verification = OrderVerification::query()
                ->where('order_id', $lockedOrder->id)
                ->lockForUpdate()
                ->first();

            if (!$verification) {
                return [
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'لم يتم إصدار رمز تحقق لهذا الطلب بعد.'
                        : 'No verification code has been issued for this order yet.',
                ];
            }

            if ($verification->isVerified()) {
                return [
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'تم توثيق تسليم هذا الطلب مسبقاً.'
                        : 'This order delivery has already been verified.',
                ];
            }

            if ($verification->isLocked()) {
                return [
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'التحقق مقفل مؤقتاً بسبب تكرار المحاولات الخاطئة.'
                        : 'Verification is temporarily locked due to repeated invalid attempts.',
                ];
            }

            if ($verification->otp_expires_at && $verification->otp_expires_at->isPast()) {
                return [
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'انتهت صلاحية رمز التحقق. يرجى طلب إعادة إرسال.'
                        : 'Verification code has expired. Please request a resend.',
                ];
            }

            if (!Hash::check($cleanOtp, $verification->otp_hash)) {
                RateLimiter::hit($rateKey, $lockoutMinutes * 60);
                $verification->attempts_count += 1;
                if ($verification->attempts_count >= $maxAttempts) {
                    $verification->locked_until = now()->addMinutes($lockoutMinutes);
                }
                $verification->save();

                return [
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'رمز التحقق غير صحيح. لم يتم الكشف عن الرمز للموزع.'
                        : 'Invalid verification code.',
                ];
            }

            // Success: clear rate limit and finalize delivery
            RateLimiter::clear($rateKey);

            $verification->verified_at = now();
            $verification->verified_by_distributor_id = $distributor->id;
            $verification->verification_method = 'blind_otp';
            $verification->save();

            $lockedOrder->delivery_status = 'delivered_otp';
            $lockedOrder->delivered_at = now();
            $lockedOrder->distributor_id = $lockedOrder->distributor_id ?? $distributor->id;
            $lockedOrder->save();

            if ($lockedOrder->organization_batch_id) {
                $batch = $lockedOrder->batch()->lockForUpdate()->first();
                if ($batch) {
                    $batch->increment('delivered_count');
                    if (($batch->delivered_count + $batch->exception_count) >= $batch->total_recipients) {
                        $batch->update(['status' => 'completed']);
                    } elseif ($batch->status === 'ready_for_distribution') {
                        $batch->update(['status' => 'in_progress']);
                    }
                }
            }

            return [
                'success' => true,
                'message' => app()->getLocale() === 'ar'
                    ? 'تم التحقق الأعمى وتوثيق التسليم الكريم بنجاح.'
                    : 'Blind OTP verified and dignified delivery recorded successfully.',
                'verification' => $verification,
            ];
        });
    }

    /**
     * Supervisor-approved exceptional delivery (clearly distinguished in reports).
     */
    public function recordSupervisorException(
        Order $order,
        User $supervisor,
        string $reason,
        ?User $distributor = null
    ): OrderVerification {
        if (!$supervisor->isAdmin()) {
            throw new RuntimeException('Only platform admins/supervisors can approve exceptional deliveries.');
        }

        return DB::transaction(function () use ($order, $supervisor, $reason, $distributor) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $verification = OrderVerification::query()->firstOrCreate(
                ['order_id' => $lockedOrder->id],
                ['otp_hash' => Hash::make(bin2hex(random_bytes(8)))]
            );

            $verification->verified_at = now();
            $verification->verified_by_distributor_id = $distributor?->id ?? $lockedOrder->distributor_id;
            $verification->verification_method = 'supervisor_exception';
            $verification->exception_reason = $reason;
            $verification->exception_approved_by_id = $supervisor->id;
            $verification->save();

            $lockedOrder->delivery_status = 'delivered_exception';
            $lockedOrder->delivered_at = now();
            $lockedOrder->save();

            if ($lockedOrder->organization_batch_id) {
                $batch = $lockedOrder->batch()->lockForUpdate()->first();
                if ($batch) {
                    $batch->increment('exception_count');
                    if (($batch->delivered_count + $batch->exception_count) >= $batch->total_recipients) {
                        $batch->update(['status' => 'completed']);
                    }
                }
            }

            return $verification;
        });
    }
}
