<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeTab = in_array($request->query('tab'), ['orders', 'beneficiaries'], true)
            ? $request->query('tab')
            : 'orders';

        // Orders linked by donor_id OR matching donor_email
        $orders = Order::query()
            ->with(['governorate', 'city', 'pickupPoint', 'items', 'packaging', 'beneficiary'])
            ->where(function ($q) use ($user) {
                $q->where('donor_id', $user->id)
                    ->orWhere('donor_email', $user->email);
            })
            ->latest()
            ->get();

        // Group recipients from this customer's purchases (Privacy-safe for Blind Pool!)
        $beneficiaries = $orders
            ->groupBy(function (Order $order) {
                if ($order->isBlindPool()) {
                    return 'pool:' . ($order->beneficiary_pool_id ?? $order->id);
                }
                return 'phone:' . ($order->recipient_phone_encrypted ?? $order->id);
            })
            ->map(function ($group) {
                /** @var Order $latest */
                $latest = $group->first();
                return [
                    'label' => $latest->donorSafeRecipientLabel(),
                    'is_blind_pool' => $latest->isBlindPool(),
                    'phone' => $latest->isBlindPool() ? null : $latest->recipient_phone_encrypted,
                    'address' => $latest->isBlindPool() ? null : $latest->recipient_address_encrypted,
                    'governorate' => $latest->governorate?->localized('name') ?? '—',
                    'governorate_id' => $latest->governorate_id,
                    'gifts_count' => $group->count(),
                    'last_item' => $latest->items->first()?->localizedSnapshotName() ?? '—',
                    'last_date' => $latest->delivered_at ?? $latest->created_at,
                    'delivery_status' => $latest->delivery_status,
                ];
            })
            ->values();

        $kpis = [
            'total_orders' => $orders->count(),
            'delivered' => $orders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count(),
            'in_progress' => $orders->whereIn('delivery_status', ['pending', 'assigned', 'out_for_delivery'])->count(),
            'beneficiaries_count' => $beneficiaries->count(),
        ];

        return view('customer.dashboard', compact('activeTab', 'orders', 'beneficiaries', 'kpis'));
    }
}
