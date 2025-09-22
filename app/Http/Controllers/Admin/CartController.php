<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);

        // Pehle check karo product already cart me hai ya nahi
        $existingCartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('size', $request->size)
            ->first();

        if ($existingCartItem) {
            return response()->json([
                'success' => false,
                'message' => 'This product is already in your cart!'
            ]);
        }

        // Selling price from product table
        $sellingPrice = $product->selling_price;

        // Calculate discount %
        $discount = 0;
        if ($product->mrp > $sellingPrice) {
            $discount = round((($product->mrp - $sellingPrice) / $product->mrp) * 100, 2);
        }

        Cart::create([
            'user_id'       => Auth::id(),
            'product_id'    => $product->id,
            'size'          => $request->size,
            'quantity'      => $request->quantity,
            'mrp'           => $product->mrp,
            'discount'      => $discount,
            'selling_price' => $sellingPrice,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!'
        ]);
    }


    public function destroy($id)
    {
        $cartItem = Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart'
        ]);
    }
}
