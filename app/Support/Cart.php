<?php

namespace App\Support;

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const SESSION_KEY = 'cart';

    public static function add(int $productId, int $qty, ?string $size, ?string $color): void
    {
        $product = ShopController::findById($productId);

        if (! $product) {
            return;
        }

        $size = $size ?: ($product['sizes'][0] ?? 'One Size');
        $color = $color ?: ($product['colors'][0] ?? 'Default');
        $key = "{$productId}|{$size}|{$color}";

        $cart = Session::get(self::SESSION_KEY, []);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = ['product_id' => $productId, 'qty' => $qty, 'size' => $size, 'color' => $color];
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public static function update(string $key, int $qty): void
    {
        $cart = Session::get(self::SESSION_KEY, []);

        if (! isset($cart[$key])) {
            return;
        }

        if ($qty < 1) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = $qty;
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public static function remove(string $key): void
    {
        $cart = Session::get(self::SESSION_KEY, []);
        unset($cart[$key]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public static function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public static function items(): array
    {
        $cart = Session::get(self::SESSION_KEY, []);
        $items = [];

        foreach ($cart as $key => $row) {
            $product = ShopController::findById($row['product_id']);

            if (! $product) {
                continue;
            }

            $items[] = [
                'key' => $key,
                'product' => $product,
                'qty' => $row['qty'],
                'size' => $row['size'],
                'color' => $row['color'],
            ];
        }

        return $items;
    }

    public static function count(): int
    {
        return (int) collect(self::items())->sum('qty');
    }

    public static function subtotal(): int
    {
        return (int) collect(self::items())->sum(fn ($i) => $i['product']['price'] * $i['qty']);
    }
}
