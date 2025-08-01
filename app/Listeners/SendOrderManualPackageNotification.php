<?php
namespace App\Listeners;

use App\Events\OrderCreated;
use App\Events\OrderManualPackage;
use App\Mail\OrderManualPackageMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderManualPackageNotification implements ShouldQueue
{
    public function handle(OrderManualPackage $event): void
    {

        // Send email to admin
        Mail::to($event->order->user ? $event->order->user->email : $event->order->details->email) // Admin email from config
            ->send(new OrderManualPackageMail($event->order));
            // echo (new OrderManualPackageMail($event->order))->render();

    }
}
