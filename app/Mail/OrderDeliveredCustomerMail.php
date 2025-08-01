<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderDeliveredCustomerMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your We Buy Diabetic Supplies order #' . $this->order->id.' Has Been Delivered!',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.orders.order-deliver',
            with: [
                'order' => $this->order,
                'customerName' => $this->order->user ? $this->order->user->name : $this->order->details->full_name, // Customize customer name
            ],
        );
    }
}
