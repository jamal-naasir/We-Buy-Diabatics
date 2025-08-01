@component('mail::message')
# New Order Received

Hello {{ $adminName }},

A new order has been placed with the following details:

- **Order ID:** #{{ $order->id }}
- **Status:** {{ $order->status }}
- **Total Amount:** ${{ number_format($order->total, 2) }}
- **Payment Method:** {{ $order->payment_method == "check"? "Business Check" : "Paypal" }}
- **Shipping Method:** {{ $order->shipping_method == "usps"? "USPS" : "FedX" }}

@component('mail::button', ['url' => url('/admin/orders')])
View Orders
@endcomponent

Thanks,<br>


[www.webuydiabeticstrips.com](http://www.webuydiabeticstrips.com)
<br>
908-882-5247

@slot('footer')
© {{ date('Y') }} We Buy Diabetic Supplies
@endslot
@endcomponent
