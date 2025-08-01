<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderCreatedAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Order Received: #' . $this->order->id,
        );
    }

    public function content(): Content
    {
        // dd($this->order);
        return new Content(
            markdown: 'emails.orders.admin-created',
            with: [
                'order' => $this->order,
                'adminName' => 'Admin', // Customize admin name
            ],
        );
    }

}

