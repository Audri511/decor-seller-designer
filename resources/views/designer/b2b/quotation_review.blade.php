<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Review Dokumen Penawaran (Quotation) B2B</title>
 <script src="https://cdn.tailwindcss.com"></script>
 <script>
 tailwind.config = {
 theme: {
 extend: {
 colors: {
 primary: '#B5733A',
 'primary-dark': '#8A5229',
 secondary: '#E3DCD6',
 },
 fontFamily: {
 sans: ['"Plus Jakarta Sans"', 'sans-serif'],
 heading: ['"Poppins"', 'sans-serif'],
 },
 letterSpacing: {
 tight: '-0.02em',
 }
 }
 }
 }
 </script>
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
 <style>
 @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
 body { background-color: #F8F6F4; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; color: #1F2937; }
 h1, h2, h3, h4, h5, h6, .font-heading, .hero-banner-text { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
 p, label, input, select, textarea, table, td, th { font-family: 'Plus Jakarta Sans', sans-serif; }
 p { line-height: 1.6; }
 a.bg-primary, button.bg-primary, button[type="submit"]:not(.btn-plain), .cta-button, .btn-primary { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
 .bg-primary { background-color: #B5733A; }
 .text-primary { color: #B5733A; }
 .border-primary { border-color: #B5733A; }
 .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
 .sidebar-transition { transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out; }
 @media (max-width: 767px) {
 #sidebar { transform: translateX(-100%); }
 #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
 #main-content { margin-left: 0 !important; }
 }
 @media (min-width: 768px) {
 #sidebar.sidebar-hidden, #sidebar.sidebar-closed { transform: translateX(-100%); }
 #main-content.main-expanded, #main-content.main-full { margin-left: 0 !important; }
 }
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('designer.partials.sidebar')

 <!-- Main Content -->
 <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
 <!-- Topbar Header -->
 <header class="h-16 bg-primary flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-40 shadow-sm text-white">
 <div class="flex items-center space-x-3 sm:space-x-4">
 <button id="toggle-sidebar" class="text-white hover:text-gray-200 focus:outline-none">
 <i class="fa-solid fa-bars text-lg"></i>
 </button>
 <div class="flex items-center space-x-2 text-xs">
 <a href="{{ b2b_route('designer.b2b.katalog') }}" class="text-white/80 hover:text-white hidden sm:inline">Mitra Produksi</a>
 <span class="text-white/50 hidden sm:inline">/</span>
 <a href="{{ b2b_route('designer.b2b.negosiasi', $quotation->rfq) }}" class="text-white/80 hover:text-white">{{ $quotation->rfq->project_name }}</a>
 <span class="text-white/50">/</span>
 <span class="font-bold text-white">Surat Penawaran Harga</span>
 </div>
 </div>

 <div class="flex items-center space-x-3 sm:space-x-4">
 <div class="text-right hidden sm:block">
 <p class="text-xs font-bold leading-none">{{ auth()->user()->full_name ?? 'Designer' }}</p>
 <p class="text-[10px] text-white/80 mt-1">Interior Designer &bull; {{ auth()->user()->designer->city ?? 'Indonesia' }}</p>
 </div>
 <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->full_name ?? 'Designer') }}&background=FAF1E8&color=B5733A" class="w-8 h-8 rounded-full border border-white/20">
 </div>
 </header>

 <!-- Body Container -->
 @php
 $rfq = $quotation->rfq;
 $seller = $rfq->seller;
 $order = $quotation->order;
 $lineItems = collect($quotation->items ?? []);
 if ($lineItems->isEmpty()) {
 $lineItems = collect($rfq->items ?? []);
 }
 $remaining = (float) $quotation->total_price - (float) $quotation->dp_amount;
 @endphp

 <div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-6xl">
 @if(session('success'))
 <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-xs font-semibold">
 <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
 </div>
 @endif
 @if($errors->any())
 <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-xs">
 <ul class="list-disc list-inside space-y-0.5">
 @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
 </ul>
 </div>
 @endif

 <!-- Header Summary Status -->
 <div class="bg-white p-5 sm:p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
 <div>
 <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
 @php
 $qStatus = [
 'DRAFT' => ['label' => 'Draft Penawaran', 'class' => 'bg-gray-100 text-gray-700'],
 'SENT' => ['label' => 'Penawaran Resmi Diterima', 'class' => 'bg-emerald-100 text-emerald-800'],
 'REVISED' => ['label' => 'Penawaran Revisi', 'class' => 'bg-amber-100 text-amber-800'],
 'ACCEPTED' => ['label' => 'Penawaran Disetujui', 'class' => 'bg-emerald-100 text-emerald-800'],
 'EXPIRED' => ['label' => 'Penawaran Kedaluwarsa', 'class' => 'bg-red-100 text-red-700'],
 ][$quotation->status] ?? ['label' => $quotation->status, 'class' => 'bg-gray-100 text-gray-700'];
 @endphp
 <span class="{{ $qStatus['class'] }} text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
 <i class="fa-solid fa-envelope-open-text mr-1"></i> {{ $qStatus['label'] }}
 </span>
 <span class="text-xs text-gray-400">Berlaku hingga <b class="text-gray-700">{{ $quotation->valid_until?->format('d M Y') ?? '-' }}</b></span>
 </div>
 <h2 class="text-xl font-bold text-gray-900 tracking-tight">{{ $rfq->project_name }}</h2>
 </div>

 <div class="flex items-center gap-2.5 shrink-0">
 <a href="{{ b2b_route('designer.b2b.negosiasi', $rfq) }}" class="h-10 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 hover:border-primary/40 hover:text-primary px-4 rounded-xl font-bold text-xs transition-all inline-flex items-center gap-2">
 <i class="fa-solid fa-comments text-primary"></i> Diskusi dengan Mitra
 </a>
 </div>
 </div>

 <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
 <!-- Kolom Kiri: Dokumen Resmi Surat Penawaran Harga -->
 <div class="xl:col-span-8 bg-white p-5 sm:p-8 rounded-xl border border-gray-100 shadow-sm space-y-6">
 <!-- Kop Dokumen -->
 <div class="border-b border-gray-100 pb-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
 <div>
 <span class="text-[10px] font-bold text-primary uppercase tracking-widest">Dokumen Resmi</span>
 <h3 class="text-lg sm:text-xl font-bold text-gray-900 mt-0.5 tracking-tight">Surat Penawaran Harga Proyek</h3>
 <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $quotation->quotation_number }}</p>
 </div>
 <div class="sm:text-right flex sm:flex-col items-center sm:items-end gap-3 sm:gap-0.5">
 <div class="flex items-center gap-2">
 <img src="{{ $seller->store_image_url }}" class="w-7 h-7 rounded-lg object-cover border border-gray-200">
 <h4 class="font-bold text-sm text-gray-900">{{ $seller->store_name }}</h4>
 </div>
 <p class="text-xs text-gray-500">{{ $seller->store_address ? \Illuminate\Support\Str::limit($seller->store_address, 50) : ($seller->city ?: 'Indonesia') }}</p>
 @if($seller->phone_number)
 <p class="text-[11px] text-gray-400"><i class="fa-solid fa-phone mr-1 text-primary/70"></i>{{ $seller->phone_number }}</p>
 @endif
 @if($seller->svlk_verified)
 <p class="text-[11px] text-emerald-600 font-bold mt-0.5">SVLK Terverifikasi</p>
 @endif
 </div>
 </div>

 <!-- Ringkasan Proyek & Pemesan -->
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-[#FAF8F6] p-4 rounded-xl border border-gray-100">
 <div>
 <p class="text-gray-400 uppercase font-bold text-[10px] tracking-wider">Ditujukan Kepada</p>
 <p class="font-bold text-gray-900 mt-1">{{ $rfq->designer->user->full_name ?? 'Desainer' }}</p>
 <p class="text-gray-600">{{ $rfq->project_name }}</p>
 <p class="text-gray-500">{{ $rfq->delivery_address ?: '-' }}</p>
 </div>
 <div>
 <p class="text-gray-400 uppercase font-bold text-[10px] tracking-wider">Estimasi &amp; Garansi</p>
 <p class="font-bold text-gray-900 mt-1">{{ $quotation->estimated_days }} Hari Kerja</p>
 <p class="text-gray-600 leading-relaxed">{{ $quotation->warranty_notes ?: '-' }}</p>
 </div>
 </div>

 <!-- Tabel Item Rincian Biaya -->
 <div>
 <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider mb-3">Rincian Item Pesanan</h4>
 <div class="overflow-x-auto border border-gray-100 rounded-xl">
 <table class="w-full text-left text-xs min-w-[540px]">
 <thead class="bg-gray-50/80 text-gray-500 font-semibold uppercase text-[10px] tracking-wider border-b border-gray-100">
 <tr>
 <th class="py-3 px-4">Deskripsi Item</th>
 <th class="py-3 px-4 text-center">Jumlah</th>
 <th class="py-3 px-4 text-right">Harga Satuan</th>
 <th class="py-3 px-4 text-right">Subtotal</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100">
 @forelse($lineItems as $item)
 @php
 $qty = (int) ($item['qty'] ?? 0);
 $unitPrice = isset($item['unit_price']) ? (float) $item['unit_price'] : null;
 @endphp
 <tr class="hover:bg-gray-50/50 transition-colors">
 <td class="py-3.5 px-4">
 <p class="font-bold text-gray-900">{{ $item['name'] ?? 'Item furnitur' }}</p>
 @if(!empty($item['note']))
 <p class="text-[11px] text-gray-400 mt-0.5">{{ $item['note'] }}</p>
 @endif
 </td>
 <td class="py-3.5 px-4 text-center font-bold text-gray-700 whitespace-nowrap">{{ $qty }} {{ $item['unit'] ?? 'Unit' }}</td>
 <td class="py-3.5 px-4 text-right text-gray-600 whitespace-nowrap">{{ $unitPrice !== null ? 'Rp ' . number_format($unitPrice, 0, ',', '.') : '—' }}</td>
 <td class="py-3.5 px-4 text-right font-bold text-gray-900 whitespace-nowrap">{{ $unitPrice !== null ? 'Rp ' . number_format($unitPrice * $qty, 0, ',', '.') : '—' }}</td>
 </tr>
 @empty
 <tr>
 <td colspan="4" class="p-6 text-center text-gray-400">Tidak ada rincian item pada penawaran ini.</td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>

 <!-- Komponen Biaya -->
 <div class="border border-gray-100 rounded-xl overflow-hidden text-xs">
 <div class="flex justify-between px-4 py-2.5 bg-white"><span class="text-gray-500">Biaya Bahan Baku</span><span class="font-semibold text-gray-800">Rp {{ number_format((float) $quotation->material_cost, 0, ',', '.') }}</span></div>
 <div class="flex justify-between px-4 py-2.5 bg-gray-50/70"><span class="text-gray-500">Ongkos Pengerjaan</span><span class="font-semibold text-gray-800">Rp {{ number_format((float) $quotation->labor_cost, 0, ',', '.') }}</span></div>
 <div class="flex justify-between px-4 py-2.5 bg-white"><span class="text-gray-500">Ongkos Kirim</span><span class="font-semibold text-gray-800">Rp {{ number_format((float) $quotation->shipping_cost, 0, ',', '.') }}</span></div>
 <div class="flex justify-between px-4 py-2.5 bg-gray-50/70"><span class="text-gray-500">PPN ({{ rtrim(rtrim(number_format((float) $quotation->tax_percent, 2, ',', '.'), '0'), ',') }}%)</span><span class="font-semibold text-gray-800">Rp {{ number_format((float) $quotation->total_price - ((float) $quotation->material_cost + (float) $quotation->labor_cost + (float) $quotation->shipping_cost), 0, ',', '.') }}</span></div>
 <div class="flex justify-between items-center px-4 py-3.5 bg-primary/5 border-t border-primary/20">
 <span class="font-bold text-gray-900 uppercase tracking-wider text-[11px]">Total Nilai Penawaran</span>
 <span class="font-bold text-primary text-lg">Rp {{ number_format((float) $quotation->total_price, 0, ',', '.') }}</span>
 </div>
 </div>

 @if($quotation->notes)
 <div class="p-4 bg-amber-50/60 rounded-xl border border-amber-100 text-xs text-gray-700 space-y-1">
 <p class="font-bold text-amber-900"><i class="fa-solid fa-note-sticky mr-1.5 text-primary"></i> Catatan Mitra Workshop</p>
 <p class="leading-relaxed">{{ $quotation->notes }}</p>
 </div>
 @endif
 </div>

 <!-- Kolom Kanan (Sticky): Jadwal Pembayaran Bertahap & Action Approval -->
 <div class="xl:col-span-4 xl:sticky xl:top-24 space-y-6">
 <!-- Pembayaran Bertahap via Decor -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex items-center space-x-2 text-primary font-bold text-xs">
 <i class="fa-solid fa-lock text-base"></i>
 <span>Pembayaran Bertahap via Decor</span>
 </div>
 <p class="text-xs text-gray-500">Dana Anda aman 100% ditahan oleh sistem Decor sampai barang diterima dan lolos pengecekan.</p>

 <!-- Tahap 1 -->
 <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200 space-y-2">
 <div class="flex items-center justify-between">
 <span class="font-bold text-xs text-emerald-900">Tahap 1 (DP {{ $quotation->dp_percentage }}%)</span>
 <span class="text-emerald-700 font-bold text-sm">Rp {{ number_format((float) $quotation->dp_amount, 0, ',', '.') }}</span>
 </div>
 <p class="text-[11px] text-emerald-800">
 Dibayar saat Anda menyetujui penawaran ini. Dana ditahan sistem hingga produksi berjalan.
 </p>
 </div>

 <!-- Tahap 2 -->
 <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-2">
 <div class="flex items-center justify-between">
 <span class="font-bold text-xs text-gray-800">Tahap 2 (Pelunasan {{ 100 - (int) $quotation->dp_percentage }}%)</span>
 <span class="text-gray-900 font-bold text-sm">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
 </div>
 <p class="text-[11px] text-gray-500">
 Diteruskan ke mitra setelah seluruh barang lolos pengecekan dan serah terima selesai.
 </p>
 </div>

 <!-- CTA Button -->
 <div class="pt-2 space-y-2">
 @if(in_array($quotation->status, ['SENT', 'REVISED'], true))
 <form method="POST" action="{{ b2b_route('designer.b2b.quotation.accept', $quotation) }}">
 @csrf
 <button type="submit" class="w-full bg-primary hover:bg-[#8C4E1E] text-white py-3.5 px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-md">
 Setujui Penawaran <i class="fa-solid fa-check ml-2"></i>
 </button>
 </form>
 <p class="text-[10px] text-gray-400 text-center">Menyetujui penawaran akan membuat pesanan proyek resmi.</p>
 @elseif($quotation->status === 'ACCEPTED' && $order && $order->payment_status === 'UNPAID')
 @php
 $vaSeed = str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);
 $vaNumbers = [
 'bca' => "88208{$vaSeed}419",
 'mandiri' => "89008{$vaSeed}721",
 'bni' => "88088{$vaSeed}305",
 ];
 @endphp
 <div class="space-y-3">
 <!-- Pilih Bank Virtual Account -->
 <div class="space-y-1.5">
 <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-500">Pilih Virtual Account</span>
 <div class="grid grid-cols-3 gap-2" id="va-bank-selector">
 <button type="button" data-bank="bca" onclick="selectVaBank('bca')" class="va-bank-btn h-11 rounded-xl border-2 border-primary bg-primary/5 flex items-center justify-center transition-all cursor-pointer px-2" title="BCA Virtual Account">
 <svg viewBox="0 0 80 28" class="h-5 w-auto" aria-label="BCA">
 <text x="40" y="20" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="800" font-size="18" fill="#00529C" letter-spacing="1">BCA</text>
 </svg>
 </button>
 <button type="button" data-bank="mandiri" onclick="selectVaBank('mandiri')" class="va-bank-btn h-11 rounded-xl border border-gray-200 bg-white hover:border-primary/40 flex items-center justify-center transition-all cursor-pointer px-2" title="Mandiri Virtual Account">
 <svg viewBox="0 0 96 28" class="h-5 w-auto" aria-label="Mandiri">
 <text x="48" y="20" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="700" font-size="15" fill="#003D79">mandiri</text>
 <path d="M18 7 Q48 1 78 7" stroke="#F5B700" stroke-width="2.5" fill="none" stroke-linecap="round"/>
 </svg>
 </button>
 <button type="button" data-bank="bni" onclick="selectVaBank('bni')" class="va-bank-btn h-11 rounded-xl border border-gray-200 bg-white hover:border-primary/40 flex items-center justify-center transition-all cursor-pointer px-2" title="BNI Virtual Account">
 <svg viewBox="0 0 80 28" class="h-5 w-auto" aria-label="BNI">
 <text x="34" y="20" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="800" font-size="17" fill="#005E6A">BNI</text>
 <rect x="57" y="6" width="10" height="14" rx="2" fill="#F15A22"/>
 </svg>
 </button>
 </div>
 </div>

 <!-- Nomor Virtual Account -->
 <div class="p-3.5 bg-[#FAF8F6] border border-gray-200/80 rounded-xl space-y-2 text-xs">
 <div class="flex items-center justify-between">
 <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400" id="va-bank-title">BCA Virtual Account</span>
 <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Otomatis</span>
 </div>
 <div class="flex items-center justify-between gap-2">
 <div class="min-w-0">
 <p class="font-mono font-bold text-gray-900 text-sm tracking-wide" id="decor-bank-acc">{{ chunk_split($vaNumbers['bca'], 4, ' ') }}</p>
 <p class="text-[11px] text-gray-500 truncate">a.n. PT Decor Interior Indonesia</p>
 </div>
 <button type="button" onclick="copyDecorBank(this)" class="h-7 px-2.5 rounded-lg bg-white border border-gray-200 hover:border-primary text-[10px] font-bold text-gray-600 hover:text-primary transition-colors cursor-pointer shrink-0">
 <i class="fa-regular fa-copy mr-1"></i>Salin
 </button>
 </div>

 <!-- Accordion Petunjuk Pembayaran VA -->
 <div class="pt-2 border-t border-gray-200/70">
 <button type="button" onclick="toggleVaTips()" class="w-full flex items-center justify-between text-[11px] font-semibold text-primary hover:underline cursor-pointer">
 <span><i class="fa-regular fa-circle-question mr-1"></i> Cara Pembayaran Virtual Account</span>
 <i id="va-tips-chevron" class="fa-solid fa-chevron-down text-[10px] transition-transform"></i>
 </button>
 <ol id="va-tips-list" class="hidden mt-2 space-y-1.5 text-[11px] text-gray-600 list-decimal list-inside leading-relaxed bg-white p-3 rounded-lg border border-gray-100">
 </ol>
 </div>
 </div>
 </div>

 <form method="POST" action="{{ b2b_route('designer.b2b.quotation.pay_dp', $quotation) }}" enctype="multipart/form-data" class="space-y-3">
 @csrf
 <div class="space-y-1.5">
 <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500">Bukti Transfer DP (Opsional)</label>
 <label for="dp-proof-input" class="flex flex-col items-center justify-center gap-1.5 p-4 border-2 border-dashed border-gray-200 hover:border-primary/50 rounded-xl bg-gray-50/70 hover:bg-primary/5 cursor-pointer transition-all text-center">
 <div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
 <i class="fa-solid fa-cloud-arrow-up text-sm"></i>
 </div>
 <span id="dp-proof-label" class="text-xs font-semibold text-gray-700">Unggah bukti transfer</span>
 <span class="text-[10px] text-gray-400">JPG, PNG, atau PDF (maks. 5MB)</span>
 </label>
 <input type="file" id="dp-proof-input" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="updateDpProofLabel(this)">
 </div>
 <button type="submit" class="w-full h-11 bg-emerald-600 hover:bg-emerald-700 text-white px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-sm cursor-pointer">
 Bayar DP via Decor <i class="fa-solid fa-lock ml-2"></i>
 </button>
 </form>
 <script>
 const vaConfig = {
 bca: {
 title: 'BCA Virtual Account',
 raw: '{{ $vaNumbers['bca'] }}',
 formatted: '{{ trim(chunk_split($vaNumbers['bca'], 4, ' ')) }}',
 tips: [
 'Buka aplikasi <b>BCA mobile (m-BCA)</b> lalu pilih menu <b>m-Transfer</b>.',
 'Pilih <b>BCA Virtual Account</b> dan tempel Nomor VA di atas.',
 'Pastikan penerima <b>PT Decor Interior Indonesia</b> & nominal DP sudah sesuai.',
 'Masukkan PIN m-BCA Anda untuk menyelesaikan pembayaran.'
 ]
 },
 mandiri: {
 title: 'Mandiri Virtual Account',
 raw: '{{ $vaNumbers['mandiri'] }}',
 formatted: '{{ trim(chunk_split($vaNumbers['mandiri'], 4, ' ')) }}',
 tips: [
 'Buka aplikasi <b>Livin\' by Mandiri</b> lalu pilih menu <b>Bayar</b>.',
 'Cari penyedia jasa <b>DECOR</b> atau masukkan Nomor VA di atas.',
 'Periksa kembali rincian tagihan DP dan klik <b>Lanjut Bayar</b>.',
 'Masukkan PIN Livin\' Anda untuk menyelesaikan transaksi.'
 ]
 },
 bni: {
 title: 'BNI Virtual Account',
 raw: '{{ $vaNumbers['bni'] }}',
 formatted: '{{ trim(chunk_split($vaNumbers['bni'], 4, ' ')) }}',
 tips: [
 'Buka aplikasi <b>BNI Mobile Banking / wondr</b> lalu pilih <b>Transfer</b>.',
 'Pilih menu <b>Virtual Account Billing</b> lalu klik tab <b>Input Baru</b>.',
 'Tempel Nomor VA di atas dan pastikan nominal DP sesuai.',
 'Masukkan password transaksi Anda untuk menyelesaikan pembayaran.'
 ]
 }
 };
 let currentVaBank = 'bca';

 function renderVaTips(bank) {
 const list = document.getElementById('va-tips-list');
 if (!list || !vaConfig[bank]) return;
 list.innerHTML = vaConfig[bank].tips.map(t => `<li>${t}</li>`).join('');
 }

 function selectVaBank(bank) {
 if (!vaConfig[bank]) return;
 currentVaBank = bank;
 document.getElementById('va-bank-title').textContent = vaConfig[bank].title;
 document.getElementById('decor-bank-acc').textContent = vaConfig[bank].formatted;
 document.querySelectorAll('.va-bank-btn').forEach(btn => {
 const active = btn.dataset.bank === bank;
 btn.classList.toggle('border-2', active);
 btn.classList.toggle('border-primary', active);
 btn.classList.toggle('bg-primary/5', active);
 btn.classList.toggle('border', !active);
 btn.classList.toggle('border-gray-200', !active);
 btn.classList.toggle('bg-white', !active);
 });
 renderVaTips(bank);
 }

 function toggleVaTips() {
 const list = document.getElementById('va-tips-list');
 const chevron = document.getElementById('va-tips-chevron');
 if (!list) return;
 if (!list.innerHTML.trim()) renderVaTips(currentVaBank);
 list.classList.toggle('hidden');
 if (chevron) chevron.classList.toggle('rotate-180');
 }

 function copyDecorBank(btn) {
 navigator.clipboard?.writeText(vaConfig[currentVaBank].raw);
 const orig = btn.innerHTML;
 btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i>Tersalin';
 setTimeout(() => { btn.innerHTML = orig; }, 1800);
 }

 function updateDpProofLabel(input) {
 const label = document.getElementById('dp-proof-label');
 if (label && input.files && input.files[0]) {
 label.textContent = input.files[0].name;
 label.classList.add('text-primary');
 }
 }

 document.addEventListener('DOMContentLoaded', () => renderVaTips('bca'));
 </script>
 @elseif($order)
 <a href="{{ b2b_route('designer.b2b.milestone', $order) }}" class="w-full bg-primary hover:bg-[#8C4E1E] text-white py-3.5 px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-md">
 Pantau Progres Produksi <i class="fa-solid fa-arrow-right ml-2"></i>
 </a>
 <p class="text-[10px] text-gray-400 text-center">
 Status pembayaran: <b>{{ str_replace('_', ' ', $order->payment_status) }}</b>
 </p>
 @endif

 <a href="{{ b2b_route('designer.b2b.katalog') }}" class="w-full h-10 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all">
 <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Katalog
 </a>
 </div>
 </div>
 </div>
 </div>
 </div>
 </main>

 <script>
 const toggleBtn = document.getElementById('toggle-sidebar');
 const sidebar = document.getElementById('sidebar');
 const main = document.getElementById('main-content');
 const backdrop = document.getElementById('sidebar-backdrop');
 const closeBtns = document.querySelectorAll('.close-sidebar-btn');

 function toggleSidebar() {
 if (window.innerWidth < 1280) {
 sidebar.classList.toggle('sidebar-open');
 if (backdrop) backdrop.classList.toggle('hidden');
 } else {
 sidebar.classList.toggle('sidebar-hidden');
 main.classList.toggle('main-expanded');
 }
 }

 function closeSidebarMobile() {
 if (window.innerWidth < 1280) {
 sidebar.classList.remove('sidebar-open');
 if (backdrop) backdrop.classList.add('hidden');
 }
 }

 if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
 if (backdrop) backdrop.addEventListener('click', closeSidebarMobile);
 closeBtns.forEach(btn => btn.addEventListener('click', closeSidebarMobile));
 </script>
<script>
(function() {
 const sidebar = document.getElementById("sidebar");
 const main = document.getElementById("main-content");
 window.toggleSidebar = function() {
 if (!sidebar) return;
 if (window.innerWidth < 768) {
 sidebar.classList.toggle("sidebar-open");
 } else {
 sidebar.classList.toggle("sidebar-hidden");
 main?.classList.toggle("main-expanded");
 }
 };
 const toggleBtn = document.getElementById("toggle-sidebar");
 if (toggleBtn && !toggleBtn.dataset.designerSidebarBound) {
 toggleBtn.dataset.designerSidebarBound = "1";
 toggleBtn.addEventListener("click", function(e) {
 e.stopImmediatePropagation();
 window.toggleSidebar();
 }, true);
 }
 main?.addEventListener("click", function(e) {
 if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar") && !e.target.closest("[onclick*=toggleSidebar]")) {
 sidebar.classList.remove("sidebar-open");
 }
 });
})();
</script>
</body>
</html>
