
@component('mail::message')

# Hey {{ $order->details->full_name }},

<div style="text-align: center; width:100%; margin: 20px auto;">
    @component('mail::button', ['url' => url("/guest/{$order->id}/{$order->guest_hash}")])
    View Order
    @endcomponent
</div>

This is great! Please give us one business day to process the order and to get your payment out


**THANK YOU!**

[www.webuydiabeticstrips.com](http://www.webuydiabeticstrips.com)
<br>
908-882-5247


@slot('footer')
© {{ date('Y') }} We Buy Diabetic Supplies
@endslot
@endcomponent
