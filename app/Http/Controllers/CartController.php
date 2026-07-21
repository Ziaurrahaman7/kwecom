<?php

namespace App\Http\Controllers;

use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'nullable|integer|min:1|max:20',
            'size' => 'nullable|string|max:30',
            'color' => 'nullable|string|max:30',
        ]);

        Cart::add(
            (int) $data['product_id'],
            (int) ($data['qty'] ?? 1),
            $data['size'] ?? null,
            $data['color'] ?? null,
        );

        return back()->with('success', 'Added to your cart.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
            'qty' => 'required|integer|min:0|max:20',
        ]);

        Cart::update($data['key'], (int) $data['qty']);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
        ]);

        Cart::remove($data['key']);

        return back()->with('success', 'Item removed from cart.');
    }
}
