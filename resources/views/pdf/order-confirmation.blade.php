
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #334155;
            font-size: 12px;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            padding: 20px;
            border-bottom: 2px solid #16a34a;
        }

        .success {
            color: #16a34a;
            font-size: 22px;
            font-weight: bold;
        }

        .section {
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #e2e8f0;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .total {
            text-align: right;
            margin-top: 20px;
        }

        .grand-total {
            font-size: 17px;
            font-weight: bold;
            color: #16a34a;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Little Nest Baby Shop</h1>

        {{-- <div class="success">
            Order Placed Successfully!
        </div> --}}

        <p>Thank you for shopping with us.</p>
    </div>

    <div class="section">
        <h3>Order Information</h3>

        <p><strong>Order Number:</strong> #{{ $order->id }}</p>

        <p>
            <strong>Order Date:</strong>
            {{ $order->created_at->format('d M Y, h:i A') }}
        </p>
    </div>

    <div class="section">
        <h3>Customer Information</h3>

        <p><strong>Name:</strong> {{ $order->customer_name }}</p>

        <p><strong>Mobile:</strong> {{ $order->mobile }}</p>

        <p><strong>Delivery Address:</strong> {{ $order->address }}</p>

        @if ($order->delivery_option_name)
            <p><strong>Delivery Option:</strong> {{ $order->delivery_option_name }}</p>
        @endif
    </div>

    <div class="section">
        <h3>Order Summary</h3>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ number_format($item->price, 2) }} BDT</td>
                        <td>{{ $item->quantity }}</td>
                        <td>
                            {{ number_format($item->price * $item->quantity, 2) }} BDT
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            <p>
                Subtotal:
                {{ number_format($subtotal, 2) }} BDT
            </p>

            <p>
                Delivery Charge:
                {{ number_format($deliveryCharge, 2) }} BDT
            </p>

            <p class="grand-total">
                Grand Total:
                {{ number_format($order->total, 2) }} BDT
            </p>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for choosing Little Nest Baby Shop!</p>
    </div>

</body>
</html>
