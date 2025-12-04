<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Database\Factories\QuoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quote extends Model
{
    /** @use HasFactory<QuoteFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'order_id',
        'is_active'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(QuoteProduct::class);
    }

    /**
     * Add or update the product in quote
     *
     * @param int $productId
     * @param int $qty
     * @return void
     */
    public function addProduct(int $productId, int $qty = 1): void
    {
        $existingProduct = $this->products()->where('product_id', $productId)->first();

        if ($existingProduct) {
            $existingProduct->update([
                'qty' => $existingProduct->qty + $qty
            ]);
            return;
        }

        $this->products()->create([
            'product_id' => $productId,
            'qty' => $qty
        ]);
    }

    /**
     * Update the product in a cart
     *
     * @param int $productId
     * @param int $qty
     * @return void
     */
    public function updateProduct(int $productId, int $qty): void
    {
        /** @var Product $existingProduct */
        $existingProduct = $this->products()->where('product_id', $productId)->first();
        if ($existingProduct) {
            $existingProduct->qty = $qty;
            $existingProduct->save();
        }
    }

    public function deleteProduct(int $productId): void
    {
        /** @var Product $existingProduct */
        $existingProduct = $this->products()->where('product_id', $productId)->first();
        if ($existingProduct) {
            $existingProduct->delete();
        }
    }

    public function getProductsQty(): int
    {
        return $this->products()->sum('qty');
    }

    public function getProductsTotalPrice(): float
    {
        return $this->products()
            ->join('products', 'quote_products.product_id', '=', 'products.id')
            ->selectRaw('SUM(products.price * quote_products.qty) as total')
            ->value('total') ?? 0;
    }

    /**
     * Merge products from passed quote to current quote and delete passed quote
     *
     * @param Quote $quote
     * @return Quote
     */
    public function merge(Quote $quote): Quote
    {
        foreach ($quote->products as $product) {
            $existingProduct = $this->products()->where('product_id', $product->product_id)->first();

            if ($existingProduct) {
                $existingProduct->update([
                    'qty' => $existingProduct->qty + $product->qty
                ]);
            } else {
                $product->quote_id = $this->id;
                $product->save();
            }
        }

        $quote->delete();

        return $this;
    }
}
