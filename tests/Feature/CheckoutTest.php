<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_add_a_product_and_place_an_order(): void
    {
        $category = Category::create(['name' => 'Rings', 'slug' => 'rings']);
        $product = Product::create(['category_id' => $category->id, 'name' => 'Dune Ring', 'slug' => 'dune-ring', 'price' => 500, 'stock' => 4, 'is_active' => true]);

        $this->post(route('cart.store', $product), ['quantity' => 2])->assertSessionHasNoErrors();
        $response = $this->post(route('checkout.store'), [
            'name' => 'Aya Ben', 'email' => 'aya@example.com', 'phone' => '0600000000',
            'address' => '10 Rue Atlas', 'city' => 'Marrakech', 'country' => 'Morocco',
            'payment_method' => 'cash_on_delivery',
        ]);

        $order = Order::first();
        $response->assertRedirect(route('checkout.success', $order));
        $this->assertDatabaseHas('orders', ['customer_id' => 1, 'subtotal' => 1000, 'shipping' => 0, 'total' => 1000]);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 2]);
        $this->assertSame(2, $product->fresh()->stock);
    }
}
