<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model {
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'url_path'
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (empty($product->url_path)) {
                $product->url_path = Str::slug($product->title);
            }
        });
    }
}
