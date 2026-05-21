<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #667eea;
        }
        .company {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        .invoice-info {
            text-align: right;
        }
        .invoice-info h2 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .invoice-info p {
            margin: 5px 0;
            color: #666;
        }
        .details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .details div {
            flex: 1;
        }
        .details h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #e0e0e0;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }
        .total-box {
            width: 300px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .total-final {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            margin-top: 10px;
            border-top: 2px solid #667eea;
            font-size: 18px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            padding-top: 30px;
            border-top: 2px solid #e0e0e0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="company">HM Collection</div>
            <p>Luxury Watches</p>
        </div>
        <div class="invoice-info">
            <h2>INVOICE</h2>
            <p><strong>Order #:</strong> {{ $order->order_number }}</p>
            <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    <div class="details">
        <div>
            <h3>Bill To:</h3>
            <p><strong>{{ $order->shipping_name }}</strong></p>
            <p>{{ $order->shipping_address }}</p>
            <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
            <p>Phone: {{ $order->shipping_phone }}</p>
        </div>
        <div>
            <h3>Shipping To:</h3>
            <p><strong>{{ $order->shipping_name }}</strong></p>
            <p>{{ $order->shipping_address }}</p>
            <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
            <p>Phone: {{ $order->shipping_phone }}</p>
        </div>
    </div>

    @if($cart && $cart->items->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: center;">Quantity</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->watch->name }}</strong><br>
                            <span style="color: #666; font-size: 12px;">{{ $item->watch->brand }}</span>
                        </td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">Rs. {{ number_format($item->price, 2) }}</td>
                        <td style="text-align: right;">Rs. {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="total-section">
        <div class="total-box">
            <div class="total-row">
                <span>Subtotal:</span>
                <span><strong>Rs. {{ number_format($order->total_amount, 2) }}</strong></span>
            </div>
            <div class="total-row">
                <span>Shipping:</span>
                <span><strong>Free</strong></span>
            </div>
            <div class="total-final">
                <span>Total:</span>
                <span style="color: #667eea;">Rs. {{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for your purchase!</p>
        <p>HM Collection - Luxury Watches</p>
    </div>
</body>
</html>
