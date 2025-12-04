<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductUrlPathTest extends TestCase
{
    use RefreshDatabase;

    public function test_url_path_is_generated_when_saving_product(): void
    {
        $product = Product::create([
            'title' => 'My Test Product',
            'description' => 'Some description',
            'price' => 123,
            'image' => null,
            'url_path' => null, // explicitly null to ensure booted() populates it
        ]);

        $this->assertSame('my-test-product', $product->url_path);
    }
}
