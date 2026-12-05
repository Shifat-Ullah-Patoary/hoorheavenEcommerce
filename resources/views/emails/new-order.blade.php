@php($emailSubtotal = $order->items->sum(fn ($item) => $item->price * $item->quantity))
@php($emailDeliveryCharge = $order->delivery_charge !== null
    ? (float) $order->delivery_charge
    : (float) $order->total - $emailSubtotal)
<h1>New order #{{ $order->id }}</h1>
<p>{{ $order->customer_name }} · {{ $order->mobile }}</p>
<p>{{ $order->address }}</p>
<ul>
@foreach ($order->items as $item)
    <li>{{ $item->product_name }} × {{ $item->quantity }} — {{ number_format($item->price * $item->quantity, 2) }} BDT</li>
@endforeach
</ul>
@if ($order->delivery_option_name)
    <p><strong>Delivery option:</strong> {{ $order->delivery_option_name }}</p>
@endif
<p>Subtotal: {{ number_format($emailSubtotal, 2) }} BDT</p>
<p>Delivery charge: {{ number_format($emailDeliveryCharge, 2) }} BDT</p>
<p><strong>Grand total: {{ number_format($order->total, 2) }} BDT</strong></p>
