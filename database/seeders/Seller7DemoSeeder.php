<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\Review;
use App\Models\Seller;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Seller7DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $seller = Seller::whereHas('user', fn ($q) => $q->where('email', 'seller@decor.com'))
                ->firstOrFail();

            $products = Product::where('seller_id', $seller->id)
                ->orderBy('id')
                ->get();

            if ($products->isEmpty()) {
                return;
            }

            $customers = Customer::whereHas('user', fn ($q) => $q->where('role', 'customer'))
                ->orderBy('id')
                ->take(6)
                ->get();

            if ($customers->isEmpty()) {
                return;
            }

            $orders = [
                ['product' => $products[0], 'quantity' => 2, 'day' => 2, 'time' => [10, 15]],
                ['product' => $products[1] ?? $products[0], 'quantity' => 1, 'day' => 5, 'time' => [13, 30]],
                ['product' => $products[2] ?? $products[0], 'quantity' => 1, 'day' => 8, 'time' => [9, 45]],
                ['product' => $products[0], 'quantity' => 3, 'day' => 11, 'time' => [15, 20]],
                ['product' => $products[1] ?? $products[0], 'quantity' => 2, 'day' => 14, 'time' => [11, 10]],
                ['product' => $products[2] ?? $products[0], 'quantity' => 1, 'day' => 17, 'time' => [16, 40]],
            ];

            $createdOrders = [];

            foreach ($orders as $index => $item) {
                $product = $item['product'];
                $customer = $customers[$index % $customers->count()];
                $date = now()->startOfMonth()->addDays($item['day'])->setTime($item['time'][0], $item['time'][1]);
                $marker = 'DEMO7 ORDER ' . ($index + 1);
                $phone = '089900000' . ($index + 1);
                $totalPrice = $product->price * $item['quantity'];

                $order = Order::where('shipping_phone', $phone)
                    ->orWhere('shipping_recipient', $marker)
                    ->first() ?? new Order();

                $order->fill([
                    'customer_id' => $customer->id,
                    'shipping_recipient' => $customer->user?->full_name ?? 'Customer Demo',
                    'shipping_phone' => $phone,
                    'shipping_city' => 'Bandung',
                    'shipping_province' => 'Jawa Barat',
                    'shipping_postal_code' => '40162',
                    'shipping_address' => 'Jl. Cihampelas No. ' . (100 + $index) . ', Bandung',
                    'total_price' => $totalPrice,
                    'shipping_courier' => 'Curated Delivery',
                    'payment_method' => 'Bank Transfer',
                    'status' => 'completed',
                    'discount_amount' => 0,
                ]);

                $order->created_at = $date;
                $order->updated_at = $date;
                $order->save();

                OrderItem::updateOrCreate(
                    ['order_id' => $order->id, 'product_id' => $product->id],
                    ['quantity' => $item['quantity'], 'price' => $product->price]
                );

                $createdOrders[] = ['order' => $order, 'product' => $product, 'date' => $date];
            }

            $returnData = [
                ['status' => 'pending', 'type' => 'refund', 'reason' => 'Kursi datang dengan goresan pada bagian sandaran.'],
                ['status' => 'pending', 'type' => 'replacement', 'reason' => 'Warna sofa tidak sesuai dengan katalog.'],
                ['status' => 'approved', 'type' => 'refund', 'reason' => 'Rangka sofa retak saat proses pengiriman.'],
                ['status' => 'approved', 'type' => 'replacement', 'reason' => 'Kain sofa sobek pada bagian lengan.'],
                ['status' => 'rejected', 'type' => 'refund', 'reason' => 'Klaim retur diajukan melewati batas waktu.'],
                ['status' => 'rejected', 'type' => 'replacement', 'reason' => 'Produk sudah digunakan dan tidak memenuhi syarat retur.'],
            ];

            foreach ($createdOrders as $index => $entry) {
                $data = $returnData[$index];
                $returnDate = $entry['date']->copy()->addDays(2);

                ProductReturn::updateOrCreate(
                    ['order_id' => $entry['order']->id, 'reason' => $data['reason']],
                    [
                        'return_type' => $data['type'],
                        'status' => $data['status'],
                        'return_date' => $returnDate->toDateString(),
                        'bank_account_number' => '1234567890',
                    ]
                );
            }

            $reviewData = [
                ['rating' => 5, 'comment' => 'Kualitas kursi sangat baik, finishing rapi dan nyaman digunakan.', 'reply' => 'Terima kasih atas ulasan Anda.'],
                ['rating' => 4, 'comment' => 'Sofa sesuai foto, pengiriman cukup cepat.', 'reply' => 'Terima kasih, kami senang Anda puas.'],
                ['rating' => 5, 'comment' => 'Pelayanan seller responsif dan produk premium.', 'reply' => null],
                ['rating' => 3, 'comment' => 'Produk bagus, tetapi pengemasan bisa lebih aman.', 'reply' => 'Terima kasih atas masukannya.'],
                ['rating' => 4, 'comment' => 'Warna sesuai ruangan, bahan terasa berkualitas.', 'reply' => 'Terima kasih atas kepercayaan Anda.'],
                ['rating' => 5, 'comment' => 'Sangat puas, akan berbelanja lagi.', 'reply' => null],
            ];

            foreach ($reviewData as $index => $data) {
                $product = $products[$index % $products->count()];
                $customer = $customers[$index % $customers->count()];

                Review::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'customer_id' => $customer->id,
                        'comment' => $data['comment'],
                    ],
                    [
                        'rating' => $data['rating'],
                        'reply' => $data['reply'],
                    ]
                );
            }

            $voucherData = [
                ['code' => 'DEMO7-10', 'name' => 'Diskon 10% Premium Decor', 'type' => 'percentage', 'value' => 10, 'min' => 500000, 'max' => 200000, 'quota' => 20],
                ['code' => 'DEMO7-50', 'name' => 'Potongan Rp 50.000 Premium Decor', 'type' => 'fixed', 'value' => 50000, 'min' => 300000, 'max' => null, 'quota' => 15],
                ['code' => 'DEMO7-15', 'name' => 'Diskon Spesial 15%', 'type' => 'percentage', 'value' => 15, 'min' => 1000000, 'max' => 300000, 'quota' => 10],
                ['code' => 'DEMO7-100', 'name' => 'Potongan Rp 100.000', 'type' => 'fixed', 'value' => 100000, 'min' => 750000, 'max' => null, 'quota' => 12],
                ['code' => 'DEMO7-20', 'name' => 'Diskon 20% Koleksi Sofa', 'type' => 'percentage', 'value' => 20, 'min' => 2000000, 'max' => 500000, 'quota' => 8],
                ['code' => 'DEMO7-25', 'name' => 'Diskon 25% Pelanggan Baru', 'type' => 'percentage', 'value' => 25, 'min' => 1500000, 'max' => 400000, 'quota' => 5],
            ];

            foreach ($voucherData as $index => $data) {
                Voucher::updateOrCreate(
                    ['seller_id' => $seller->id, 'code' => $data['code']],
                    [
                        'name' => $data['name'],
                        'discount_type' => $data['type'],
                        'discount_value' => $data['value'],
                        'min_purchase' => $data['min'],
                        'max_discount' => $data['max'],
                        'start_date' => now()->startOfMonth()->addDays($index),
                        'end_date' => now()->addMonths(2)->endOfMonth(),
                        'quota' => $data['quota'],
                    ]
                );
            }
        });
    }
}
