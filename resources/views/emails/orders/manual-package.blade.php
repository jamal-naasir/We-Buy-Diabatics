@component('mail::message')
# Action Required: Additional Package Details Needed

Dear Customer,

To complete your order (#{{ $order->id }}), we need some extra information about your package. Please provide the following details:

- **Dimensions of your package/label:**
- **Weight of your package/label:**

For your reference, here is your selected payment method:
@switch($order->payment_method)
    @case('bank')
        Bank Transfer
        @break
    @case('venmo')
        Venmo
        @break
    @case('zelle')
        Zelle
        @break
    @case('paypal')
        Paypal
        @break
    @case('cashapp')
        Cashapp
        @break
    @default
        Unknown Payment Method
@endswitch

And your shipping method: {{ $order->shipping_method == "usps" ? "USPS" : "FedX" }}


Thank you for your cooperation.

Best regards,<br>

[www.webuydiabeticstrips.com](http://www.webuydiabeticstrips.com)
<br>
908-882-5247

@slot('footer')
© {{ date('Y') }} We Buy Diabetic Supplies
@endslot
@endcomponent
