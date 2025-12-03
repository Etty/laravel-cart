<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addProduct(Request $request): JsonResponse
    {
        $quote = $request->session()->get('quote');
        if (!$quote) {
            $quote = Quote::create([
                'user_id' => auth()->id()
            ]);
            $quote->save();
            $request->session()->put('quote', $quote);
        }

        /**
         * @var Quote $quote
         */
        $quote->addProduct((int)$request->input('product_id'), (int)$request->input('qty', 1));

        return response()->json([
            'product_id' => $request->input('product_id'),
            'status' => 200,
            'message' => 'Product added to cart successfully'
        ]);
    }

    public function updateProduct(Request $request): JsonResponse
    {
        /** @var Quote|null $quote */
        $quote = $request->session()->get('quote');
        if (!$quote) {
            return response()->json([
                'status' => 500,
                'message' => 'Cannot update product. Active cart session not found'
            ]);
        }
        $quote->updateProduct((int)$request->input('product_id'), (int)$request->input('qty'));
        return response()->json([
            'status' => 200,
            'message' => 'Product updated successfully'
        ]);
    }

    public function deleteProduct(Request $request): JsonResponse
    {
        /** @var Quote|null $quote */
        $quote = $request->session()->get('quote');
        if (!$quote) {
            return response()->json([
                'status' => 500,
                'message' => 'Cannot delete product. Active cart session not found'
            ]);
        }
        $quote->deleteProduct((int)$request->input('product_id'));
        return response()->json([
            'status' => 200,
            'message' => 'Product deleted successfully'
        ]);
    }

    public function clearCart(Request $request): JsonResponse
    {
        /** @var Quote|null $quote */
        $quote = $request->session()->get('quote');
        if ($quote) {
            $quote->products()->delete();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Cart cleared successfully'
        ]);
    }

    public function getCart(Request $request): JsonResponse
    {
        $totalQty = 0;
        $items = [];

        /** @var Quote|null $quote */
        $quote = $request->session()->get('quote', null);
        if ($quote) {
            $totalQty = $quote->getProductsQty();
            $items = $quote->products()->with('product')->get();
        }
        return response()->json([
            'status' => 200,
            'total_qty' => $totalQty,
            'total_price' => $quote->getProductsTotalPrice(),
            'items' => $items
        ]);
    }
}
