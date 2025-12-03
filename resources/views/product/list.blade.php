@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-item">
                    <a href="{{ route('products.show', ['product' => $product->id]) }}">
                        <img src="{{ $product->image }}" alt="{{ $product->title }}">
                        <h3>{{ $product->title }}</h3>
                        <div class="price">${{ number_format($product->price, 2) }}</div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
