<?php

// tests/Feature/OrderEventTest.php
use App\Events\OrderCreated;
use App\Listeners\SendOrderCreatedNotification;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OrderEventTest extends TestCase
{
    public function test_order_created_event_dispatches_listener()
    {
        Event::fake();

        // Dispatch the event
        $order = Order::factory()->create();
        OrderCreated::dispatch($order);

        // Assert the listener was called
        Event::assertDispatched(OrderCreated::class);
        Event::assertListening(
            OrderCreated::class,
            SendOrderCreatedNotification::class
        );
    }
}
