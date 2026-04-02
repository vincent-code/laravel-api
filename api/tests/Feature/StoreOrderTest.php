<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StoreOrderTest extends TestCase
{
    public function test_user_can_create_order_and_stock_is_decremented(): void
    {
        $customer = Customer::factory()->create();

        $product = Product::factory()->create([
            'price' => 100,
            'stock_quantity' => 10,
        ]);

        $response = $this->postJson('/api/v1/orders', [
            'customer_id' => $customer->id,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ],
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
            'total_amount' => 200,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 8, // было 10 → стало 8
        ]);
    }
}
