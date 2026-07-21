<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    /**
     * Product catalogue, shaped as plain arrays so views stay framework-agnostic.
     */
    public static function products(): array
    {
        return self::mapProducts(Product::with('category')->where('is_active', true)->latest()->get());
    }

    public static function find(string $slug): ?array
    {
        $product = Product::with('category')->where('slug', $slug)->first();

        return $product ? self::mapProduct($product) : null;
    }

    public static function findById(int $id): ?array
    {
        $product = Product::with('category')->find($id);

        return $product ? self::mapProduct($product) : null;
    }

    public static function related(array $product, int $limit = 4): array
    {
        $items = Product::with('category')
            ->where('category_id', function ($query) use ($product) {
                $query->select('category_id')
                    ->from('products')
                    ->where('id', $product['id']);
            })
            ->where('id', '!=', $product['id'])
            ->where('is_active', true)
            ->take($limit)
            ->get();

        return self::mapProducts($items);
    }

    private static function mapProducts($products): array
    {
        return $products->map(fn ($p) => self::mapProduct($p))->values()->all();
    }

    private static function mapProduct($p): array
    {
        return [
            'id' => $p->id,
            'slug' => $p->slug,
            'name' => $p->name,
            'category' => $p->category->name,
            'price' => (int) $p->price,
            'old_price' => $p->old_price ? (int) $p->old_price : null,
            'rating' => (float) $p->rating,
            'reviews' => $p->reviews_count,
            'badge' => $p->badge,
            'image' => $p->image_url,
            'image_hover' => $p->image_hover_url,
            'gallery' => $p->gallery_urls ?: [$p->image_url],
            'description' => $p->description,
            'colors' => $p->colors ?? [],
            'sizes' => $p->sizes ?? [],
            'sku' => $p->sku,
            'stock' => $p->stock,
        ];
    }

    public function home()
    {
        $products = self::products();

        return view('home', [
            'title' => 'Aurelia',
            'featured' => array_slice($products, 0, 8),
            'newArrivals' => collect($products)->where('badge', 'New')->take(4)->values()->all(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function index(Request $request)
    {
        $products = collect(self::products());

        if ($category = $request->query('category')) {
            $products = $products->filter(
                fn ($p) => strtolower($p['category']) === strtolower($category)
            );
        }

        if ($search = $request->query('q')) {
            $products = $products->filter(
                fn ($p) => str_contains(strtolower($p['name']), strtolower($search))
            );
        }

        return view('shop.index', [
            'title' => 'Shop All',
            'products' => $products->values()->all(),
            'activeCategory' => $category ?? null,
            'total' => $products->count(),
        ]);
    }

    public function show(string $slug)
    {
        $product = self::find($slug);

        abort_if(! $product, 404);

        return view('shop.show', [
            'title' => $product['name'],
            'product' => $product,
            'related' => self::related($product),
        ]);
    }

    public function cart()
    {
        return view('cart', [
            'title' => 'Your Cart',
            'cartItems' => Cart::items(),
        ]);
    }

    public function shipping()
    {
        if (! count(Cart::items())) {
            return redirect()->route('cart')->with('error', 'Your cart is empty. Add some products before checking out.');
        }

        return view('checkout.shipping', [
            'title' => 'Shipping',
            'cartItems' => Cart::items(),
            'old' => Session::get('checkout.shipping', []),
        ]);
    }

    public function storeShipping(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'district' => 'required|string|max:120',
            'postal_code' => 'required|string|max:20',
            'shipping_method' => 'required|in:standard,express',
        ]);

        Session::put('checkout.shipping', $data);

        return redirect()->route('checkout.payment');
    }

    public function payment()
    {
        if (! Session::has('checkout.shipping')) {
            return redirect()->route('checkout.shipping');
        }

        if (! count(Cart::items())) {
            return redirect()->route('cart')->with('error', 'Your cart is empty. Add some products before checking out.');
        }

        return view('checkout.payment', [
            'title' => 'Payment',
            'cartItems' => Cart::items(),
        ]);
    }

    public function placeOrder(Request $request)
    {
        $shipping = Session::get('checkout.shipping');
        $cartItems = Cart::items();

        if (! $shipping || ! count($cartItems)) {
            return redirect()->route('checkout.shipping');
        }

        $request->validate([
            'payment_method' => 'required|in:card,bkash,nagad,cod',
        ]);

        $subtotal = collect($cartItems)->sum(fn ($i) => $i['product']['price'] * $i['qty']);
        $shippingCost = $shipping['shipping_method'] === 'express' ? 250 : 0;

        $order = Order::create([
            'order_number' => 'AUR-'.strtoupper(Str::random(6)),
            'customer_name' => $shipping['customer_name'],
            'email' => $shipping['email'],
            'phone' => $shipping['phone'],
            'address' => $shipping['address'],
            'city' => $shipping['city'],
            'district' => $shipping['district'],
            'postal_code' => $shipping['postal_code'],
            'shipping_method' => $shipping['shipping_method'],
            'payment_method' => $request->input('payment_method'),
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $subtotal + $shippingCost,
            'status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item['product']['id'],
                'product_name' => $item['product']['name'],
                'product_image' => $item['product']['image'],
                'price' => $item['product']['price'],
                'qty' => $item['qty'],
                'size' => $item['size'],
                'color' => $item['color'],
            ]);
        }

        Session::forget('checkout.shipping');
        Session::put('checkout.last_order_id', $order->id);
        Cart::clear();

        return redirect()->route('checkout.thank-you');
    }

    public function thankYou()
    {
        $order = null;
        $orderId = Session::get('checkout.last_order_id');

        if ($orderId) {
            $order = Order::with('items')->find($orderId);
        }

        if (! $order) {
            return redirect()->route('home');
        }

        return view('checkout.thank-you', [
            'title' => 'Thank You',
            'order' => $order,
        ]);
    }
}
