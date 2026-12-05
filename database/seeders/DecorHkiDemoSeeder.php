<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DecorHkiDemoSeeder extends Seeder
{
    /**
     * Membersihkan data uji/bercandaan dan memastikan seluruh halaman
     * Seller & Designer (termasuk seluruh ruang chat) terisi data realistis
     * dan profesional untuk demonstrasi & HKI.
     */
    public function run(): void
    {
        // 1. Rapikan nama & alamat proyek Pesanan Proyek / Mitra Produksi
        DB::table('b2b_rfqs')->where('id', 7)->update([
            'delivery_address' => 'Jl. Braga No. 48, Bandung, Jawa Barat',
        ]);
        DB::table('b2b_rfqs')->where('id', 24)->update([
            'project_name' => 'Butik Dago — Meja Display & Rak Kayu',
            'delivery_address' => 'Jl. Ir. H. Juanda No. 82, Bandung, Jawa Barat',
            'wood_type' => 'Kayu Jati Solid',
        ]);
        DB::table('b2b_rfqs')->where('id', 25)->update([
            'project_name' => 'Kafe Kopi Nusantara — Set Meja & Kursi',
            'delivery_address' => 'Jl. Surya Kencana No. 24, Sukabumi, Jawa Barat',
            'wood_type' => 'Kayu Sungkai Natural',
        ]);

        // Rapikan kota workshop Seller #14 ("Bandung persib" -> "Bandung, Jawa Barat")
        DB::table('sellers')->where('id', 14)->update([
            'city' => 'Bandung, Jawa Barat',
        ]);

        // Pastikan nominal DP (escrow_balance) tidak tampil Rp 0 pada order yang sudah dibayar
        DB::table('b2b_orders')->where('id', 15)->where('escrow_balance', '<=', 0)->update([
            'escrow_balance' => 54390000.00,
        ]);
        DB::table('b2b_orders')->where('id', 18)->where('escrow_balance', '<=', 0)->update([
            'escrow_balance' => 5022750.00,
        ]);

        // Bersihkan teks lama di tabel notifications
        DB::table('notifications')
            ->where('data', 'like', '%24th hmml store%')
            ->update([
                'data' => DB::raw("REPLACE(data, '24th hmml store', 'Butik Dago — Meja Display & Rak Kayu')"),
            ]);

        // 2. Rapikan judul portofolio & konsultasi + brief yang masih bertuliskan "Dummy..."
        DB::table('designer_portfolios')->where('id', 32)->update([
            'title' => 'Renovasi Rumah Tropis Bandung',
        ]);

        $consultationRenames = [
            51 => 'Konsultasi Penataan Ruang Makan',
            54 => 'Desain Ruang Santai Minimalis',
            55 => 'Penataan Foyer & Ruang Tamu',
            56 => 'Renovasi Rumah Tropis Bandung',
            60 => 'Renovasi Kamar Tidur Utama Lantai 1',
        ];
        foreach ($consultationRenames as $id => $title) {
            DB::table('consultations')->where('id', $id)->update(['title' => $title]);
        }

        DB::table('consultations')->where('id', 80)->update([
            'description' => 'Membutuhkan penataan ulang ruang kerja rumah ukuran 4×3 meter dengan rak buku dinding kayu natural, pencahayaan hangat, serta meja kerja ergonomis bergaya Japandi modern.',
        ]);

        // 3. Rapikan percakapan Ruang Diskusi Proyek B2B (RFQ 25)
        $b2bMsgUpdates = [
            72 => 'Halo tim Designer Decor, kami telah menerima spesifikasi dan sampel material untuk Kafe Kopi Nusantara. Silakan konfirmasi finishing yang dipilih agar kami mulai produksi.',
            73 => 'Halo Pak Budi, terima kasih. Kami setuju menggunakan finishing natural matte sesuai sampel kayu sungkai yang dikirimkan kemarin.',
            74 => 'Baik, apakah estimasi pengerjaan 14 hari kerja sudah termasuk pengiriman ke lokasi Sukabumi?',
            75 => 'Betul, seluruh unit sudah melewati tahap QC dan sedang dalam proses pengiriman ke alamat proyek. Terima kasih atas kerja samanya.',
        ];
        foreach ($b2bMsgUpdates as $id => $msg) {
            DB::table('b2b_negotiations')->where('id', $id)->update(['message' => $msg]);
        }

        // 4. Bersihkan Chat Admin Designer (user 20 <-> admin 5) & isi percakapan sopan
        $adminId = DB::table('users')->where('role', 'admin')->value('id') ?? 5;
        DB::table('chats')
            ->where(fn ($q) => $q->where('sender_id', 20)->where('receiver_id', $adminId))
            ->orWhere(fn ($q) => $q->where('sender_id', $adminId)->where('receiver_id', 20))
            ->delete();

        DB::table('chats')->insert([
            [
                'sender_id' => 20,
                'receiver_id' => $adminId,
                'message' => 'Selamat siang Admin DECOR, saya ingin menanyakan proses verifikasi portofolio 360° yang baru saja saya unggah.',
                'is_read' => 1,
                'created_at' => now()->subHours(5),
                'updated_at' => now()->subHours(5),
            ],
            [
                'sender_id' => $adminId,
                'receiver_id' => 20,
                'message' => 'Selamat siang, terima kasih telah menghubungi tim bantuan DECOR. Portofolio Anda sedang dalam antrean verifikasi dan akan selesai dalam 1×24 jam.',
                'is_read' => 1,
                'created_at' => now()->subHours(4)->subMinutes(45),
                'updated_at' => now()->subHours(4)->subMinutes(45),
            ],
            [
                'sender_id' => 20,
                'receiver_id' => $adminId,
                'message' => 'Baik, terima kasih banyak atas respons cepatnya. Mohon informasinya juga bila ada kelengkapan berkas tambahan.',
                'is_read' => 1,
                'created_at' => now()->subHours(4)->subMinutes(30),
                'updated_at' => now()->subHours(4)->subMinutes(30),
            ],
            [
                'sender_id' => $adminId,
                'receiver_id' => 20,
                'message' => 'Seluruh berkas studio dan portofolio Anda sudah lengkap. Kami akan mengirimkan notifikasi otomatis begitu statusnya disetujui.',
                'is_read' => 1,
                'created_at' => now()->subHours(4)->subMinutes(20),
                'updated_at' => now()->subHours(4)->subMinutes(20),
            ],
        ]);

        // 5. Pastikan Chat Admin Seller (user 19 <-> admin 5) terisi percakapan sopan
        DB::table('chats')
            ->where(fn ($q) => $q->where('sender_id', 19)->where('receiver_id', $adminId))
            ->orWhere(fn ($q) => $q->where('sender_id', $adminId)->where('receiver_id', 19))
            ->delete();

        DB::table('chats')->insert([
            [
                'sender_id' => 19,
                'receiver_id' => $adminId,
                'message' => 'Selamat pagi Admin DECOR, kami ingin mengonfirmasi jadwal pencairan dana untuk pesanan proyek yang telah selesai serah terima.',
                'is_read' => 1,
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
            [
                'sender_id' => $adminId,
                'receiver_id' => 19,
                'message' => 'Selamat pagi tim Premium Decor. Dokumen berita acara serah terima sudah kami verifikasi, pencairan dana dijadwalkan masuk ke rekening BCA hari ini.',
                'is_read' => 1,
                'created_at' => now()->subHours(5)->subMinutes(40),
                'updated_at' => now()->subHours(5)->subMinutes(40),
            ],
            [
                'sender_id' => 19,
                'receiver_id' => $adminId,
                'message' => 'Baik Admin, terima kasih banyak atas bantuannya.',
                'is_read' => 1,
                'created_at' => now()->subHours(5)->subMinutes(30),
                'updated_at' => now()->subHours(5)->subMinutes(30),
            ],
        ]);

        // 6. Isi percakapan Ruang Konsultasi #80 (agar tidak tampil "Belum Ada Pesan")
        if (DB::table('consultation_messages')->where('consultation_id', 80)->count() === 0) {
            $custUserId = DB::table('customers')
                ->where('id', DB::table('consultations')->where('id', 80)->value('customer_id'))
                ->value('user_id') ?? 46;

            DB::table('consultation_messages')->insert([
                [
                    'consultation_id' => 80,
                    'sender_id' => $custUserId,
                    'message' => 'Halo tim Designer Decor, saya ingin menata ruang kerja di rumah agar lebih rapi dengan rak buku dinding kayu natural dan pencahayaan hangat.',
                    'created_at' => now()->subDays(2),
                    'updated_at' => now()->subDays(2),
                ],
                [
                    'consultation_id' => 80,
                    'sender_id' => 20,
                    'message' => 'Halo Pak Kevin, terima kasih atas brief-nya. Kami sudah menyiapkan konsep 3D awal dan rincian RAB dengan material kayu sungkai natural serta lampu LED warm white.',
                    'created_at' => now()->subDays(2)->addHours(2),
                    'updated_at' => now()->subDays(2)->addHours(2),
                ],
                [
                    'consultation_id' => 80,
                    'sender_id' => $custUserId,
                    'message' => 'Konsepnya sudah sangat cocok! Boleh minta revisi minor untuk menambah satu laci penyimpanan di bawah meja kerja?',
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subDay(),
                ],
                [
                    'consultation_id' => 80,
                    'sender_id' => 20,
                    'message' => 'Siap Pak Kevin, revisi tambahan laci penyimpanan sedang kami perbarui pada gambar kerja dan RAB. Akan segera kami unggah hari ini.',
                    'created_at' => now()->subHours(12),
                    'updated_at' => now()->subHours(12),
                ],
            ]);
        }

        // 7. Pastikan Riwayat Laporan Pusat Bantuan Seller (19) & Designer (20) terisi realistis
        if (DB::table('supports')->where('user_id', 19)->count() === 0) {
            DB::table('supports')->insert([
                [
                    'user_id' => 19,
                    'subject' => 'Konfirmasi Verifikasi Produk Baru Katalog',
                    'message' => 'Halo Admin, mohon bantu pengecekan status persetujuan produk furnitur terbaru yang telah kami unggah.',
                    'status' => 'resolved',
                    'admin_reply' => 'Produk telah ditinjau dan disetujui. Saat ini sudah tayang di katalog DECOR.',
                    'created_at' => now()->subDays(4),
                    'updated_at' => now()->subDays(3),
                ],
                [
                    'user_id' => 19,
                    'subject' => 'Pertanyaan Jadwal Pencairan Dana Pesanan Proyek',
                    'message' => 'Mohon informasi estimasi pencairan dana setelah berita acara serah terima ditandatangani desainer.',
                    'status' => 'pending',
                    'admin_reply' => null,
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subDay(),
                ],
            ]);
        }

        if (DB::table('supports')->where('user_id', 20)->count() === 0) {
            DB::table('supports')->insert([
                [
                    'user_id' => 20,
                    'subject' => 'Permintaan Verifikasi Portofolio 360 Derajat',
                    'message' => 'Halo Admin, kami telah mengunggah karya portofolio panorama 360° terbaru. Mohon bantuannya untuk verifikasi.',
                    'status' => 'resolved',
                    'admin_reply' => 'Portofolio 360° Anda sudah disetujui dan tampil di profil publik desainer.',
                    'created_at' => now()->subDays(5),
                    'updated_at' => now()->subDays(4),
                ],
                [
                    'user_id' => 20,
                    'subject' => 'Konfirmasi Batas Revisi Desain Konsultasi',
                    'message' => 'Mohon panduan terkait pengajuan penawaran tambahan apabila klien memerlukan revisi di luar kuota 3 kali.',
                    'status' => 'pending',
                    'admin_reply' => null,
                    'created_at' => now()->subHours(18),
                    'updated_at' => now()->subHours(18),
                ],
            ]);
        }

        // 8. Bersihkan teks "Dummy" pada consultation_quotes & email ".dummy@decor.test" pada users
        DB::table('consultation_quotes')
            ->where('notes', 'like', '%Dummy%')
            ->orWhere('notes', 'like', '%dummy%')
            ->update([
                'notes' => 'Penawaran RAB dan konsep desain interior telah disetujui klien.',
            ]);

        $dummyUsers = DB::table('users')
            ->where('email', 'like', '%dummy%')
            ->orWhere('username', 'like', '%dummy%')
            ->get(['id', 'username', 'email']);

        foreach ($dummyUsers as $u) {
            $cleanEmail = str_replace(['.dummy@decor.test', 'dummy@decor.test'], ['@decor.id', '@decor.id'], $u->email);
            $cleanUser = str_replace(['_dummy', 'dummy'], '', $u->username);
            DB::table('users')->where('id', $u->id)->update([
                'username' => $cleanUser ?: ('klien_' . $u->id),
                'email' => $cleanEmail,
            ]);
        }

        // 9. Pastikan Laporan Penjualan Seller bulan berjalan (Desember 2026) terisi transaksi selesai
        $decDates = [
            89 => now()->subDays(1)->setTime(15, 20, 0),
            88 => now()->subDays(2)->setTime(11, 10, 0),
            87 => now()->subDays(3)->setTime(14, 45, 0),
            86 => now()->subDays(4)->setTime(9, 30, 0),
        ];
        foreach ($decDates as $oid => $dt) {
            DB::table('orders')->where('id', $oid)->update([
                'status' => 'completed',
                'created_at' => $dt,
                'updated_at' => $dt,
            ]);
            DB::table('order_items')->where('order_id', $oid)->update([
                'created_at' => $dt,
                'updated_at' => $dt,
            ]);
        }

        // 10. Lengkapi nominal quote disetujui untuk Konsultasi #81 & #82 agar tidak Rp 0 di Laporan Pendapatan Designer
        $missingQuotes = [
            81 => ['amount' => 2850000, 'notes' => 'Penawaran konsultasi warna cat dan tata pencahayaan telah disetujui klien.'],
            82 => ['amount' => 4750000, 'notes' => 'Penawaran desain kitchen set minimalis apartemen telah disetujui klien.'],
        ];
        foreach ($missingQuotes as $cid => $qData) {
            $exists = DB::table('consultation_quotes')
                ->where('consultation_id', $cid)
                ->where('status', 'accepted')
                ->exists();
            if (!$exists && DB::table('consultations')->where('id', $cid)->exists()) {
                DB::table('consultation_quotes')->insert([
                    'consultation_id' => $cid,
                    'amount' => $qData['amount'],
                    'status' => 'accepted',
                    'notes' => $qData['notes'],
                    'created_at' => now()->subDays(5),
                    'updated_at' => now()->subDays(4),
                ]);
            }
        }

        // 11. Lengkapi data rekening bank Seller & Designer agar tidak kosong atau 12345678
        DB::table('sellers')->where('id', 7)->update([
            'bank_name' => 'Bank Central Asia (BCA)',
            'account_number' => '8820419520',
        ]);
        DB::table('designers')->where('id', 4)->update([
            'bank_name' => 'BCA',
            'account_number' => '7740182930',
        ]);

        // 12. Rapikan notifikasi Seller (19) & Designer (20) agar bervariasi, berbahasa Indonesia baku, dan tajam
        DB::table('notifications')->where('notifiable_id', 19)->delete();
        $sellerNotifs = [
            [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\\Notifications\\NewOrderNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => 19,
                'data' => json_encode([
                    'type' => 'new_order',
                    'title' => 'Pesanan Baru Masuk (#ORD-00089)',
                    'icon' => 'fa-bag-shopping',
                    'message' => 'Anda menerima pesanan baru untuk Meja Makan Kayu Jati dari Kevin Hartono senilai Rp 6.000.000.',
                    'order_id' => 89,
                ]),
                'read_at' => null,
                'created_at' => now()->subHours(5),
                'updated_at' => now()->subHours(5),
            ],
            [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\\Notifications\\NewOrderNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => 19,
                'data' => json_encode([
                    'type' => 'b2b_rfq',
                    'title' => 'Permintaan Pesanan Proyek B2B Baru',
                    'icon' => 'fa-industry',
                    'message' => 'Designer Decor mengajukan spesifikasi proyek "Butik Dago — Meja Display & Rak Kayu". Tinjau dan kirimkan penawaran harga.',
                ]),
                'read_at' => null,
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
            [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\\Notifications\\NewOrderNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => 19,
                'data' => json_encode([
                    'type' => 'b2b_payment',
                    'title' => 'Pembayaran DP Tahap 1 Diterima',
                    'icon' => 'fa-wallet',
                    'message' => 'Dana DP sebesar Rp 5.022.750 untuk proyek "Kafe Kopi Nusantara — Set Meja & Kursi" telah diverifikasi sistem DECOR.',
                ]),
                'read_at' => null,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\\Notifications\\NewOrderNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => 19,
                'data' => json_encode([
                    'type' => 'product_approved',
                    'title' => 'Produk Katalog Disetujui Admin',
                    'icon' => 'fa-circle-check',
                    'message' => 'Produk "Kursi Santai Rotan Natural" telah lulus kurasi Admin DECOR dan kini aktif tayang di etalase toko.',
                ]),
                'read_at' => null,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\\Notifications\\NewOrderNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => 19,
                'data' => json_encode([
                    'type' => 'new_order',
                    'title' => 'Pesanan Selesai & Dana Dicairkan (#ORD-00088)',
                    'icon' => 'fa-truck-fast',
                    'message' => 'Pesanan #ORD-00088 telah diterima oleh pembeli. Dana penjualan sebesar Rp 10.000.000 diteruskan ke rekening toko.',
                    'order_id' => 88,
                ]),
                'read_at' => null,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
        ];
        DB::table('notifications')->insert($sellerNotifs);
        DB::table('notifications')->where('notifiable_id', 20)->update(['read_at' => null]);

        // 13. Rapikan teks ulasan yang terlalu santai pada consultation_reviews
        DB::table('consultation_reviews')
            ->where('comment', 'like', '%gak lama gak cepet%')
            ->update([
                'rating' => 5,
                'comment' => 'Pengerjaan desain rapi, komunikatif, dan sesuai dengan konsep ruangan yang kami inginkan.',
            ]);
    }
}
