@component('mail::message')

# Hey {{ $order->details->full_name }},

Congratulations on the sale! Order **#{{ $order->id }}**.
<br>
Attached to this email is your printable shipping label to mail in your supplies.
<br>
Please note: If you asked for a label to be mailed to you, please wait at least a week for your label to come.
<br>
Please note: If you requested a box **and** a label, please wait at least 6 business days to receive it.
<br>

<div style="text-align: center; width:100%; margin: 20px auto;">
    @component('mail::button', ['url' => url("/guest/{$order->id}/{$order->guest_hash}")])
    View Order
    @endcomponent
</div>

## SHIPPING INSTRUCTIONS:
1.	Find a sturdy box, such as a shoe box or amazon box. Do not use an envelope or bubble pack. USPS locations also have FREE boxes you can use.
2.	Please do not attempt to take any labels off of your products, this could potentially cause damage to the product and result in a deduction. We keep all your information confidential and will not share  it with any 3rd party
3.	Place your items in the box, fill it with packing material such as shipping paper, plastic bags, bubble rap, etc. Loose boxes in a big box may get damaged
4.	Close the box with tape, and then tape the shipping label to the box securely. 
5.	Drop your package off at a USPS location, or give it to your local postman (not a drop box)
6.	We check in product within 1 business day of receiving it and pay you within 1 business day of checking it in.


**THANK YOU!**

[www.webuydiabeticstrips.com](http://www.webuydiabeticstrips.com)
<br>
908-882-5247


@slot('footer')
© {{ date('Y') }} We Buy Diabetic Supplies
@endslot
@endcomponent