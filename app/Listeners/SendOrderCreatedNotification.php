<?php
namespace App\Listeners;

use App\Events\OrderCreated;
use App\Mail\OrderCreatedAdminMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCreatedCustomerMail;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderCreatedNotification implements ShouldQueue
{
    public function handle(OrderCreated $event): void
    {

        $order = $event->order;
        // Send email to admin using the address from config
        $adminEmail = config('mail.admin.address', 'admin@cash4diabeticstrips.com');
        Mail::to($adminEmail)->send(new OrderCreatedAdminMail($order));

        try {
            $mail = new OrderCreatedCustomerMail($event->order);

            if (!$mail->labelData) {
                Log::warning("No label data for order {$event->order->id}");
            }

            Mail::to($event->order->details->email)
                ->send($mail);

        } catch (\Exception $e) {
            Log::error("Failed to send customer email for order {$event->order->id}: " . $e->getMessage());
        }

        // Send email to admin
        // Mail::to('fozianadeem786786@gmail.com') // Admin email from config
        //     ->send(new OrderCreatedAdminMail($event->order));
        //     echo (new OrderCreatedAdminMail($event->order))->render();

    }
}
