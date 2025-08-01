<?php

namespace App\Listeners;

use App\Events\OrderDelivered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Mail\OrderDeliveredCustomerMail;
use Illuminate\Support\Facades\Mail;

class SendOrderDeliveredNotification implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderDelivered $event): void
    {
        // dd($event->order, 'Order Approved Event Fired');
        // Send email to customer
        Mail::to($event->order->user ? $event->order->user->email : $event->order->details->email)
            ->send(new OrderDeliveredCustomerMail($event->order));
    }

}
