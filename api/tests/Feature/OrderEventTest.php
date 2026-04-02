<?php

namespace Tests\Feature;

use App\Events\OrderConfirmed;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OrderEventTest extends TestCase
{
    public function test_event_dispatched_when_order_confirmed(): void
    {
        Event::fake();

        $customer = Customer::factory()->create();

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => 'new',
        ]);

        $this->patchJson("/api/v1/orders/{$order->id}/status", [
            'status' => 'confirmed',
        ]);

        Event::assertDispatched(OrderConfirmed::class);
    }
}
