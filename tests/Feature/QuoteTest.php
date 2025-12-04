<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Quote;
use App\Models\QuoteProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_add_a_new_product_to_quote()
    {
        $quote = Quote::factory()->create();
        $product = Product::factory()->create(['price' => 100]);

        $quote->addProduct($product->id, 2);

        $this->assertDatabaseHas('quote_products', [
            'quote_id' => $quote->id,
            'product_id' => $product->id,
            'qty' => 2,
        ]);
    }
    
    public function test_increments_quantity_if_product_already_exists()
    {
        $quote = Quote::factory()->create();
        $product = Product::factory()->create();

        $quote->addProduct($product->id, 1);
        $quote->addProduct($product->id, 3);

        $this->assertEquals(4, $quote->products()->first()->qty);
    }

    public function test_can_update_product_quantity()
    {
        $quote = Quote::factory()->create();
        $product = Product::factory()->create();

        $quote->addProduct($product->id, 5);
        $quote->updateProduct($product->id, 10);

        $this->assertEquals(10, $quote->products()->first()->qty);
    }
    
    public function test_can_delete_a_product_from_quote()
    {
        $quote = Quote::factory()->create();
        $product = Product::factory()->create();

        $quote->addProduct($product->id, 2);
        $quote->deleteProduct($product->id);

        $this->assertDatabaseMissing('quote_products', [
            'quote_id' => $quote->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_can_get_total_quantity_of_products()
    {
        $quote = Quote::factory()->create();
        $p1 = Product::factory()->create();
        $p2 = Product::factory()->create();

        $quote->addProduct($p1->id, 2);
        $quote->addProduct($p2->id, 3);

        $this->assertEquals(5, $quote->getProductsQty());
    }

    public function test_can_get_total_price_of_products()
    {
        $quote = Quote::factory()->create();
        $p1 = Product::factory()->create(['price' => 50]);
        $p2 = Product::factory()->create(['price' => 20]);

        $quote->addProduct($p1->id, 2); // 100
        $quote->addProduct($p2->id, 3); // 60

        $this->assertEquals(160.0, $quote->getProductsTotalPrice());
    }

    public function test_can_merge_two_quotes()
    {
        $quote1 = Quote::factory()->create();
        $quote2 = Quote::factory()->create();

        $p1 = Product::factory()->create();
        $p2 = Product::factory()->create();

        $quote1->addProduct($p1->id, 2);
        $quote2->addProduct($p1->id, 3);
        $quote2->addProduct($p2->id, 1);

        $quote1->merge($quote2);

        $this->assertEquals(5, $quote1->products()->where('product_id', $p1->id)->first()->qty);
        $this->assertEquals(1, $quote1->products()->where('product_id', $p2->id)->first()->qty);

        $this->assertDatabaseMissing('quotes', ['id' => $quote2->id]);
    }
}
