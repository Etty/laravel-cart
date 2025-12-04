@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="thumbnail">
                    <img src="{{ $product->image }}" alt="{{ $product->title }}" class="img-responsive">
                </div>
            </div>

            <div class="messages"></div>
            <div class="col-md-6">
                <h1 class="page-header">{{ $product->title }}</h1>

                <h3 class="text-primary">
                    ${{ number_format($product->price, 2) }}
                </h3>

                <form method="POST" action="{{ route('cart.addProduct') }}" class="form-inline" id="add-to-cart-form" style="margin-bottom: 20px;">
                    @csrf
                    <div class="form-group">
                        <label for="qty" class="control-label">Quantity:</label>
                        <input type="number" id="qty" name="qty" value="1" min="1" class="form-control" style="width: 80px;" required>
                    </div>
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <button type="submit" class="btn btn-primary">
                        Add to Cart
                    </button>
                </form>

                <div class="well">
                    {{ $product->description }}
                </div>
            </div>
        </div>
    </div>

    <script type="application/ld+json">
        {!! json_encode([
            '@'.'context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $product->title,
            'image' => $product->image,
            'description' => strip_tags($product->description),
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'USD',
                'price' => $product->price,
            ],
        ]) !!}
    </script>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('#add-to-cart-form').on('submit', function (e) {
                e.preventDefault();

                var form = $(this);
                var button = form.find('button[type="submit"]');
                var originalText = button.text();

                button.prop('disabled', true);
                button.text('Adding...');

                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        $('.messages').append('<div class="alert alert-success">' + response.message + '</div>');
                        $(document).trigger('cart:updated');
                    },
                    error: function (xhr, status, error) {
                        console.error('Error adding to cart:', error);
                        $('.messages').append('<div class="alert alert-danger">' + error + '</div>');
                    },
                    complete: function () {
                        button.prop('disabled', false);
                        button.text(originalText);
                    }
                });
            });
        });
    </script>
@endsection
