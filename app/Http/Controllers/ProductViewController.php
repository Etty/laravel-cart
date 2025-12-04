<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class ProductViewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Factory|View
     */
    public function index(): Factory|View
    {
        return view('product.list', [
            'products' => Product::all(),
            'title' => 'Catalog',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): Factory|View
    {
        return view('product.view', [
            'product' => $product,
            'title' => $product->title,
            'description' => strip_tags($product->description)
        ]);
    }
}
