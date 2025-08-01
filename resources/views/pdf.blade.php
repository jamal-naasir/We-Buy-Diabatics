<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Summary - Order #{{ $order->id }}</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .header { text-align: center; margin-bottom: 20px; }
    .header img { max-width: 200px; }
    .company-details { text-align: center; margin-bottom: 20px; }
    .company-details h2 { margin: 5px 0; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    .total { text-align: right; font-size: 1.1em; }
    .footer { text-align: center; margin-top: 30px; font-size: 0.9em; color: #555; }
  </style>
</head>
<body>

  <!-- Company Details -->
  <div class="header">
    <img src="{{ public_path('images/we-buy-logo.png') }}" alt="We Buy Diabetic Supplies Logo" width="650" height="105" />

  </div>
  <div class="company-details">
    <h2>We Buy Diabetic Supplies</h2>
    <p>8 Morningside CT<br>Flemington, NJ 08822</p>
  </div>
  <hr>

  <!-- Order Items -->
  <h3>Order Items</h3>
  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $item)
      <tr>
        <td>{{ $item->product_variant->type ?? '' }}</td>
        <td>{{ $item->quantity }}</td>
        <td>${{ number_format($item->price, 2) }}</td>
        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
      </tr>
      @endforeach
      <tr>
        <td colspan="3" class="total"><strong>Total:</strong></td>
        <td><strong>${{ number_format($order->total, 2) }}</strong></td>
      </tr>
    </tbody>
  </table>

  <!-- Order Details -->
  <h3>Order Details</h3>
  <table>
    <tr>
      <th>Order #</th>
      <td>{{ $order->id }}</td>
    </tr>
    <tr>
      <th>Customer Name</th>
      <td>{{ $order->details->full_name }}</td>
    </tr>
    <tr>
      <th>Email</th>
      <td>{{ $order->details->email }}</td>
    </tr>
    <tr>
      <th>Shipping Address</th>
      <td>
        {{ $order->details->address1 }}<br>
        @if($order->details->address2)
          {{ $order->details->address2 }}<br>
        @endif
        {{ $order->details->city }}, {{ $order->details->state }} {{ $order->details->zip }}<br>
        {{ $order->details->country }}
      </td>
    </tr>
    <tr>
      <th>Payment Method</th>
      <td>{{ ucfirst($order->payment_method) }}</td>
    </tr>
    <tr>
      <th>Order Date</th>
      <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
    </tr>
    <tr>
      <th>Status</th>
      <td>{{ ucfirst($order->status) }}</td>
    </tr>
  </table>

  <!-- Footer -->
  <div class="footer">
    <p>Thank you for your order!</p>
    <p>&copy; {{ date('Y') }} We Buy Diabetic Supplies</p>
  </div>
</body>
</html>
