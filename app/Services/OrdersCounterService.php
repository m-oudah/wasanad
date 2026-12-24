<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemGovernorateStock;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrdersCounterService
{
    /**
     * Transition an order to paid and increment items.orders_count strictly once
     * inside a database transaction, guarded by orders_counted_at.
     */
    public function markOrderPaidAndIncrementCounters(
        Order $order,
        ?string $paymentGateway = null,
        ?string $paymentReference = null
    ): Order {
        return DB::transaction(function () use ($order, $paymentGateway, $paymentReference) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedOrder->payment_status = 'paid';
            $lockedOrder->paid_at = $lockedOrder->paid_at ?? now();
            if ($paymentGateway) {
                $lockedOrder->payment_gateway = $paymentGateway;
            }
            if ($paymentReference) {
                $lockedOrder->payment_reference = $paymentReference;
            }

            // Counter Cache Guard: increment ONLY if not previously counted
            if ($lockedOrder->orders_counted_at === null) {
                foreach ($lockedOrder->items as $orderItem) {
                    Item::query()
                        ->whereKey($orderItem->item_id)
                        ->increment('orders_count', $orderItem->quantity);

                    // Safely decrement governorate stock
                    $stock = ItemGovernorateStock::query()
                        ->where('item_id', $orderItem->item_id)
                        ->where('governorate_id', $lockedOrder->governorate_id)
                        ->lockForUpdate()
                        ->first();

                    if ($stock) {
                        $stock->stock_quantity = max(0, $stock->stock_quantity - $orderItem->quantity);
                        $stock->syncAvailabilityStatus();
                        $stock->save();
                    }
                }

                $lockedOrder->orders_counted_at = now();
            }

            $lockedOrder->save();

            return $lockedOrder->fresh(['items', 'governorate', 'verification']);
        });
    }

    /**
     * Refund an order and safely decrement items.orders_count ONLY if it was previously counted.
     */
    public function markOrderRefundedAndDecrementCounters(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->orders_counted_at !== null) {
                foreach ($lockedOrder->items as $orderItem) {
                    $item = Item::query()->whereKey($orderItem->item_id)->lockForUpdate()->first();
                    if ($item) {
                        $item->orders_count = max(0, $item->orders_count - $orderItem->quantity);
                        $item->save();
                    }

                    // Restore governorate stock on refund
                    $stock = ItemGovernorateStock::query()
                        ->where('item_id', $orderItem->item_id)
                        ->where('governorate_id', $lockedOrder->governorate_id)
                        ->lockForUpdate()
                        ->first();

                    if ($stock) {
                        $stock->stock_quantity += $orderItem->quantity;
                        $stock->syncAvailabilityStatus();
                        $stock->save();
                    }
                }

                $lockedOrder->orders_counted_at = null;
            }

            $lockedOrder->payment_status = 'refunded';
            $lockedOrder->refunded_at = now();
            if (in_array($lockedOrder->delivery_status, ['pending', 'assigned'], true)) {
                $lockedOrder->delivery_status = 'cancelled';
            }
            $lockedOrder->save();

            return $lockedOrder->fresh(['items']);
        });
    }
}
