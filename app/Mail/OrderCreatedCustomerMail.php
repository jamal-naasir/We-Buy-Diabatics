<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

class OrderCreatedCustomerMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $labelData;

    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->labelData = $this->parseLabelData();
    }

    public function build()
    {
        $email = $this->subject("Your We Buy Diabetic Supplies order #{$this->order->id} has been received!")
            ->markdown('emails.orders.customer-order-confirmation');

        if ($this->labelData) {
            $email->attachData(
                base64_decode($this->labelData),
                "ShippingLabel-{$this->order->id}.pdf",
                ['mime' => 'application/pdf']
            );
        }

        return $email;
    }

    private function parseLabelData()
    {
        if (!$this->order->details->label_data) return null;

        try {
            $labels = json_decode($this->order->details->label_data, true);
            $label = $labels['label1'] ?? $this->order->details->label_data;

            // Validate base64 format
            if (!preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $label)) {
                throw new \Exception('Invalid label format');
            }

            return $label;
        } catch (\Exception $e) {
            Log::error("Invalid label data for order {$this->order->id}: " . $e->getMessage());
            return null;
        }
    }

}
