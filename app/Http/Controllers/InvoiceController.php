<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function show(string $orderNumber): View
    {
        $order = Order::query()
            ->with(['items', 'packaging', 'governorate', 'city', 'pickupPoint', 'beneficiary'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('orders.invoice', compact('order'));
    }

    public function download(string $orderNumber): Response
    {
        $order = Order::query()
            ->with(['items', 'packaging', 'governorate', 'city', 'pickupPoint', 'beneficiary'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $html = view('orders.invoice', [
            'order' => $order,
            'isDownload' => true,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="hadeyati-invoice-' . $order->order_number . '.html"',
        ]);
    }
}
