<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderPdfController extends Controller
{
    public function download(Order $order)
    {
        $order->load('items');

        $subtotal = $order->items->sum(
            fn ($item) => $item->price * $item->quantity
        );

        $deliveryCharge = $order->delivery_charge !== null
            ? (float) $order->delivery_charge
            : (float) $order->total - $subtotal;

        $pdf = Pdf::loadView('pdf.order-confirmation', compact(
            'order',
            'subtotal',
            'deliveryCharge'
        ));

        return $pdf->download('order-'.$order->id.'.pdf');
    }
}
