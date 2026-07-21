<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        if ($products->isEmpty()) {
            return;
        }

        $customers = [
            ['name' => 'Nusrat Jahan', 'email' => 'nusrat.jahan@example.com', 'phone' => '01711223344', 'city' => 'Dhaka', 'district' => 'Dhaka'],
            ['name' => 'Rafiul Islam', 'email' => 'rafiul.islam@example.com', 'phone' => '01822334455', 'city' => 'Chattogram', 'district' => 'Chattogram'],
            ['name' => 'Farhana Akter', 'email' => 'farhana.akter@example.com', 'phone' => '01933445566', 'city' => 'Sylhet', 'district' => 'Sylhet'],
            ['name' => 'Tanvir Ahmed', 'email' => 'tanvir.ahmed@example.com', 'phone' => '01644556677', 'city' => 'Khulna', 'district' => 'Khulna'],
            ['name' => 'Sadia Islam', 'email' => 'sadia.islam@example.com', 'phone' => '01555667788', 'city' => 'Rajshahi', 'district' => 'Rajshahi'],
            ['name' => 'Imran Hossain', 'email' => 'imran.hossain@example.com', 'phone' => '01766778899', 'city' => 'Dhaka', 'district' => 'Dhaka'],
            ['name' => 'Mahfuza Rahman', 'email' => 'mahfuza.rahman@example.com', 'phone' => '01877889900', 'city' => 'Dhaka', 'district' => 'Dhaka'],
            ['name' => 'Kamrul Hasan', 'email' => 'kamrul.hasan@example.com', 'phone' => '01988990011', 'city' => 'Barishal', 'district' => 'Barishal'],
        ];

        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'delivered', 'cancelled'];
        $paymentMethods = ['card', 'bkash', 'nagad', 'cod'];
        $shippingMethods = ['standard', 'express'];

        foreach ($customers as $i => $customer) {
            $items = $products->random(min(3, $products->count()));
            $subtotal = 0;

            $order = Order::create([
                'order_number' => 'AUR-'.strtoupper(Str::random(6)),
                'customer_name' => $customer['name'],
                'email' => $customer['email'],
                'phone' => $customer['phone'],
                'address' => 'House 12, Road 5, '.$customer['city'],
                'city' => $customer['city'],
                'district' => $customer['district'],
                'postal_code' => '1200',
                'shipping_method' => $shippingMethods[$i % count($shippingMethods)],
                'payment_method' => $paymentMethods[$i % count($paymentMethods)],
                'subtotal' => 0,
                'shipping_cost' => $i % 2 === 0 ? 0 : 250,
                'total' => 0,
                'status' => $statuses[$i % count($statuses)],
                'created_at' => now()->subDays(count($customers) - $i),
                'updated_at' => now()->subDays(count($customers) - $i),
            ]);

            foreach ($items as $product) {
                $qty = rand(1, 2);
                $subtotal += $product->price * $qty;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'price' => $product->price,
                    'qty' => $qty,
                    'size' => collect($product->sizes ?? ['One Size'])->random(),
                    'color' => collect($product->colors ?? ['Default'])->random(),
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal + $order->shipping_cost,
            ]);
        }
    }
}
