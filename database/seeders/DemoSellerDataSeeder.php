<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSellerDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $seller = Seller::whereHas('user', fn ($q) => $q->where('email', 'teststore@gmail.com'))->first()
                ?? Seller::firstOrFail();

            $customer = Customer::firstOrFail();

            $vouchers = [
                [
                    'code' => 'DEMO10',
                    'name' => 'Diskon 10% Demo',
                    'discount_type' => 'percentage',
                    'discount_value' => 10,
                    'min_purchase' => 500000,
                    'max_discount' => 200000,
                    'start_date' => now()->startOfMonth(),
                    'end_date' => now()->addMonth()->endOfMonth(),
                    'quota' => 20,
                ],
                [
                    'code' => 'DEMO50',
                    'name' => 'Potongan Rp 50.000 Demo',
                    'discount_type' => 'fixed',
                    'discount_value' => 50000,
                    'min_purchase' => 300000,
                    'max_discount' => null,
                    'start_date' => now()->startOfMonth(),
                    'end_date' => now()->addMonth()->endOfMonth(),
                    'quota' => 15,
                ],
                [
                    'code' => 'DEMO15',
                    'name' => 'Diskon Spesial 15% Demo',
                    'discount_type' => 'percentage',
                    'discount_value' => 15,
                    'min_purchase' => 1000000,
                    'max_discount' => 300000,
                    'start_date' => now()->startOfMonth(),
                    'end_date' => now()->addMonths(2)->endOfMonth(),
                    'quota' => 10,
                ],
            ];

            foreach ($vouchers as $voucherData) {
                Voucher::firstOrCreate(
                    ['seller_id' => $seller->id, 'code' => $voucherData['code']],
                    $voucherData
                );
            }

            $products = Product::where('seller_id', $seller->id)
                ->orderBy('id')
                ->take(3)
                ->get();

            if ($products->count() === 0) {
                return;
            }

            $demoOrders = [
                [
                    'marker' => 'DEMO REPORT 1',
                    'product' => $products->get(0),
                    'quantity' => 2,
                    'date' => now()->startOfMonth()->addDays(2)->setTime(10, 15),
                ],
                [
                    'marker' => 'DEMO REPORT 2',
                    'product' => $products->get(1) ?? $products->get(0),
                    'quantity' => 3,
                    'date' => now()->startOfMonth()->addDays(5)->setTime(14, 30),
                ],
                [
                    'marker' => 'DEMO REPORT 3',
                    'product' => $products->get(2) ?? $products->get(0),
                    'quantity' => 1,
                    'date' => now()->startOfMonth()->addDays(8)->setTime(16, 45),
                ],
            ];

            foreach ($demoOrders as $item) {
                $product = $item['product'];
                $totalPrice = $product->price * $item['quantity'];

                $order = Order::where('customer_id', $customer->id)
                    ->where('shipping_recipient', $item['marker'])
                    ->first();

                if (! $order) {
                    $order = new Order();
                    $order->fill([
                        'customer_id' => $customer->id,
                        'shipping_recipient' => $item['marker'],
                        'shipping_phone' => '081234567890',
                        'shipping_city' => 'Bandung',
                        'shipping_province' => 'Jawa Barat',
                        'shipping_postal_code' => '40162',
                        'shipping_address' => 'Jl. Sukajadi No. 123',
                        'total_price' => $totalPrice,
                        'shipping_courier' => 'Curated Delivery',
                        'payment_method' => 'Bank Transfer',
                        'status' => 'completed',
                        'discount_amount' => 0,
                    ]);
                    $order->created_at = $item['date'];
                    $order->updated_at = $item['date'];
                    $order->save();
                }

                OrderItem::firstOrCreate(
                    ['order_id' => $order->id, 'product_id' => $product->id],
                    ['quantity' => $item['quantity'], 'price' => $product->price]
                );
            }
        });
    }
}
