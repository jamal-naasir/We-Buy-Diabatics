@component('mail::message')

# Hey {{ $order->details->full_name }},

<div style="text-align: center; width:100%; margin: 20px auto;">
    @component('mail::button', ['url' => url("/guest/{$order->id}/{$order->guest_hash}")])
    View Order
    @endcomponent
</div>

Congratulations! We hope to see you again soon.

**THANK YOU!**

[www.webuydiabeticstrips.com](http://www.webuydiabeticstrips.com)
<br>
908-882-5247


@slot('footer')
© {{ date('Y') }} We Buy Diabetic Supplies
@endslot
@endcomponent
