<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class OrderRateLimitTest extends TestCase
{
    public function test_rate_limit_on_order_creation(): void
    {
        $customer = Customer::factory()->create();

        $product = Product::factory()->create([
            'stock_quantity' => 100,
        ]);

        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/v1/orders', [
                'customer_id' => $customer->id,
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                    ],
                ],
            ])->assertStatus(Response::HTTP_CREATED);
        }

        // 11 запрос
        $response = $this->postJson('/api/v1/orders', [
            'customer_id' => $customer->id,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertStatus(Response::HTTP_TOO_MANY_REQUESTS);
    }
}
