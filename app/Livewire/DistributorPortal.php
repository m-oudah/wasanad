<?php

namespace App\Livewire;

use App\Models\Order;
use App\Services\BlindOtpService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class DistributorPortal extends Component
{
    public string $activeTab = 'pending'; // pending | completed
    public array $otpInputs = [];
    public ?string $feedbackMessage = null;
    public bool $feedbackSuccess = false;

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->feedbackMessage = null;
    }

    public function verifyDelivery(int $orderId, BlindOtpService $blindOtpService): void
    {
        $order = Order::query()->findOrFail($orderId);
        $otp = (string) ($this->otpInputs[$orderId] ?? '');

        $result = $blindOtpService->verifyOtp($order, $otp, auth()->user());
        $this->feedbackSuccess = $result['success'];
        $this->feedbackMessage = $result['message'];

        if ($result['success']) {
            unset($this->otpInputs[$orderId]);
        }
    }

    public function render()
    {
        $user = auth()->user();

        $pendingOrders = Order::query()
            ->with(['governorate', 'city', 'pickupPoint', 'items', 'packaging'])
            ->where('payment_status', 'paid')
            ->whereIn('delivery_status', ['pending', 'assigned', 'out_for_delivery'])
            ->when($user->isDistributor() && $user->governorate_id, function ($q) use ($user) {
                $q->where('governorate_id', $user->governorate_id);
            })
            ->latest()
            ->take(30)
            ->get();

        $completedOrders = Order::query()
            ->with(['governorate', 'city', 'items', 'verification'])
            ->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])
            ->when($user->isDistributor(), function ($q) use ($user) {
                $q->where('distributor_id', $user->id);
            })
            ->latest('delivered_at')
            ->take(25)
            ->get();

        return view('livewire.distributor-portal', [
            'pendingOrders' => $pendingOrders,
            'completedOrders' => $completedOrders,
        ]);
    }
}
