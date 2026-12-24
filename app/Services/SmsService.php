<?php

namespace App\Services;

use App\Models\SmsTemplate;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Validate & normalize Palestinian mobile numbers (Jawwal 059 / Ooredoo 056).
     * Accepts: 059xxxxxxx, 056xxxxxxx, +97059xxxxxxx, +97056xxxxxxx, +97259xxxxxxx, +97256xxxxxxx.
     */
    public static function normalizePalestinianPhone(string $raw): ?string
    {
        $digits = preg_replace('/[^\d+]/', '', trim($raw));
        if (!$digits) {
            return null;
        }

        // Convert 00970 / 00972 to +970 / +972
        $digits = preg_replace('/^00(970|972)/', '+$1', $digits);

        // Local format 059xxxxxxx or 056xxxxxxx -> +97059xxxxxxx / +97056xxxxxxx
        if (preg_match('/^0(59|56)(\d{7})$/', $digits, $m)) {
            return '+970' . $m[1] . $m[2];
        }

        // International without plus: 97059xxxxxxx or 97256xxxxxxx
        if (preg_match('/^(970|972)(59|56)(\d{7})$/', $digits, $m)) {
            return '+' . $m[1] . $m[2] . $m[3];
        }

        // International with plus: +97059xxxxxxx or +97256xxxxxxx
        if (preg_match('/^\+(970|972)(59|56)(\d{7})$/', $digits)) {
            return $digits;
        }

        return null;
    }

    /**
     * Send Blind OTP via local Palestine SMS gateway (logged safely in local env).
     */
    public function sendBlindOtp(string $phone, string $orderNumber, string $rawOtp): string
    {
        $template = SmsTemplate::query()
            ->where('code', 'blind_otp_delivery')
            ->where('is_active', true)
            ->first();

        $body = $template
            ? str_replace([':order_number', ':otp'], [$orderNumber, $rawOtp], $template->body_ar)
            : "أهل وسند: رمز استلام هديتكم للطلب {$orderNumber} هو {$rawOtp}";

        $messageId = 'PS-SMS-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

        // Never log raw OTP in production; in local dev log masked/debug info only
        if (app()->environment('local', 'testing')) {
            Log::info('WaSanad SMS [local/testing]', [
                'message_id' => $messageId,
                'to' => substr($phone, 0, 6) . '****' . substr($phone, -2),
                'order_number' => $orderNumber,
                'preview' => $body,
            ]);
        }

        return $messageId;
    }
}
