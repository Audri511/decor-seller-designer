<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Pelacak Progres Produksi</title>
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
 <a href="{{ b2b_route('designer.b2b.negosiasi', $order->rfq) }}" class="text-white/80 hover:text-white">{{ $order->rfq->project_name }}</a>
 <span class="text-white/50">/</span>
 <span class="font-bold text-white">Progres Produksi</span>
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
 $rfq = $order->rfq;
 $seller = $rfq->seller;
 $quotation = $order->quotation;
 $progress = $order->progress_percent;
 $itemSource = ($quotation && !empty($quotation->items)) ? $quotation->items : ($rfq->items ?? []);
 $totalUnits = collect($itemSource)->sum('qty');
 $allMilestonesDone = $order->milestones->isNotEmpty() && $order->milestones->every(fn ($m) => $m->progress_percent >= 100);

 $orderStatusLabels = [
 'AWAITING_DP' => ['label' => 'Menunggu DP', 'class' => 'bg-amber-100 text-amber-800'],
 'IN_PRODUCTION' => ['label' => 'Dalam Produksi', 'class' => 'bg-amber-100 text-amber-800'],
 'READY_FOR_DELIVERY' => ['label' => 'Siap Dikirim', 'class' => 'bg-blue-100 text-blue-800'],
 'DELIVERED' => ['label' => 'Tiba di Lokasi', 'class' => 'bg-emerald-100 text-emerald-800'],
 'COMPLETED' => ['label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-800'],
 'CANCELLED' => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-700'],
 ];
 $orderStatus = $orderStatusLabels[$order->status] ?? ['label' => str_replace('_', ' ', $order->status), 'class' => 'bg-amber-100 text-amber-800'];

 $delivery = $order->delivery;
 $finalPaid = in_array($order->payment_status, [\App\Models\B2bOrder::PAYMENT_FULL_HELD, \App\Models\B2bOrder::PAYMENT_RELEASED], true);
 $released = $order->payment_status === \App\Models\B2bOrder::PAYMENT_RELEASED;
 $isShipped = in_array($order->status, [\App\Models\B2bOrder::STATUS_DELIVERED, \App\Models\B2bOrder::STATUS_COMPLETED], true);
 $awaitingDelivery = $order->status === \App\Models\B2bOrder::STATUS_READY_FOR_DELIVERY;
 $deliveryStatusLabels = [
 'PREPARING' => ['label' => 'Disiapkan / Muat Barang', 'class' => 'bg-amber-100 text-amber-800'],
 'IN_TRANSIT' => ['label' => 'Dalam Perjalanan', 'class' => 'bg-blue-100 text-blue-800'],
 'DELIVERED' => ['label' => 'Tiba di Lokasi', 'class' => 'bg-emerald-100 text-emerald-800'],
 ];
 $deliveryStatus = $delivery ? ($deliveryStatusLabels[$delivery->status] ?? ['label' => $delivery->status, 'class' => 'bg-gray-100 text-gray-700']) : null;
 @endphp

 <div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl">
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

 <!-- Header Bar -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
 <div>
 <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
 <span class="{{ $orderStatus['class'] }} text-[10px] font-bold px-3 py-1 rounded-full tracking-wide">
 <i class="fa-solid fa-hammer mr-1"></i> {{ $orderStatus['label'] }}
 </span>
 <span class="text-xs text-gray-400">No. Pesanan: {{ $order->order_number }}</span>
 </div>
 <h2 class="text-xl font-bold text-gray-900">Progres Produksi: {{ $rfq->project_name }}</h2>
 <p class="text-xs text-gray-500 mt-0.5">
 Mitra Workshop: <b class="text-gray-700">{{ $seller->store_name }}</b>
 &bull; Total Pesanan: <b class="text-primary">{{ $totalUnits ?: count($itemSource) }} Unit</b>
 </p>
 </div>

 <div class="flex items-center gap-2.5 shrink-0">
 <a href="{{ b2b_route('designer.b2b.negosiasi', $order->rfq) }}" class="h-10 px-4 rounded-xl border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 transition-all inline-flex items-center">
 <i class="fa-solid fa-comments mr-2 text-primary"></i> Diskusi Mitra
 </a>
 @if($isShipped)
 <a href="{{ b2b_route('designer.b2b.bast', $order) }}" class="h-10 bg-primary hover:bg-[#8C4E1E] text-white px-5 rounded-xl font-bold text-xs transition-all shadow-sm inline-flex items-center">
 Konfirmasi Terima <i class="fa-solid fa-box-open ml-2"></i>
 </a>
 @elseif($awaitingDelivery)
 <span class="h-10 bg-blue-50 text-blue-700 border border-blue-200 px-4 rounded-xl font-bold text-xs inline-flex items-center cursor-not-allowed" title="Mitra workshop sedang menyiapkan pengiriman">
 <i class="fa-solid fa-truck-fast mr-2"></i> Menunggu Pengiriman
 </span>
 @else
 <span class="h-10 bg-gray-100 text-gray-400 px-4 rounded-xl font-bold text-xs inline-flex items-center cursor-not-allowed" title="Konfirmasi penerimaan aktif setelah barang tiba di lokasi proyek">
 Konfirmasi Terima <i class="fa-solid fa-lock ml-2 text-[10px]"></i>
 </span>
 @endif
 </div>
 </div>

 <!-- Total Progres & Status Dana -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex items-center justify-between text-xs font-bold">
 <div class="flex items-center space-x-2">
 <i class="fa-solid fa-bars-progress text-primary text-base"></i>
 <span class="text-gray-900">Total Progres Produksi</span>
 </div>
 <span class="text-primary text-sm font-bold">{{ $progress }}% Rampung</span>
 </div>
 <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
 <div class="bg-gradient-to-r from-amber-500 to-[#B5733A] h-3 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
 </div>

 <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 text-center text-xs">
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Target Pengiriman</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $rfq->deadline?->format('d M Y') ?? '-' }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Estimasi Selesai</p>
 <p class="font-bold {{ $allMilestonesDone ? 'text-emerald-600' : 'text-amber-600' }} mt-0.5">
 {{ $allMilestonesDone ? 'Selesai Produksi' : ($quotation->estimated_days ?? '-') . ' Hari Kerja' }}
 </p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Tahap Selesai</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $order->milestones->where('progress_percent', '>=', 100)->count() }} / {{ $order->milestones->count() }} Tahap</p>
 </div>
 <div class="p-3 {{ $finalPaid ? 'bg-emerald-50 border border-emerald-200' : 'bg-gray-50' }} rounded-xl">
 <p class="text-[10px] {{ $finalPaid ? 'text-emerald-700' : 'text-gray-400' }} uppercase font-bold">{{ $released ? 'Dana Diteruskan' : 'Dana Ditahan Sistem' }}</p>
 <p class="font-bold {{ $finalPaid ? 'text-emerald-700' : 'text-gray-800' }} mt-0.5">
 @if($released)
 Selesai
 @else
 Rp {{ number_format((float) $order->escrow_balance, 0, ',', '.') }}
 @endif
 </p>
 </div>
 </div>
 </div>

 <!-- Stepper Alur Pasca Produksi -->
 @php
 $steps = [
 ['label' => 'Produksi & Pengecekan', 'hint' => $progress . '% rampung', 'done' => $allMilestonesDone, 'active' => ! $allMilestonesDone],
 ['label' => 'Pelunasan 50%', 'hint' => $finalPaid ? 'Dana 100% aman' : 'Menunggu pelunasan', 'done' => $finalPaid, 'active' => $allMilestonesDone && ! $finalPaid],
 ['label' => 'Pengiriman', 'hint' => $delivery ? ($deliveryStatus['label'] ?? $delivery->status) : 'Menunggu surat jalan', 'done' => $isShipped, 'active' => $finalPaid && ! $isShipped],
 ['label' => 'Terima Barang', 'hint' => $released ? 'Dana diteruskan ke mitra' : 'Setelah barang tiba', 'done' => $released, 'active' => $isShipped && ! $released],
 ];
 @endphp
 <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
 @foreach($steps as $i => $step)
 <div class="flex items-start space-x-3 p-3 rounded-xl {{ $step['done'] ? 'bg-emerald-50/60' : ($step['active'] ? 'bg-amber-50/60 ring-1 ring-amber-500/30' : 'bg-gray-50') }}">
 <span class="w-7 h-7 shrink-0 rounded-full flex items-center justify-center text-[11px] font-bold {{ $step['done'] ? 'bg-emerald-600 text-white' : ($step['active'] ? 'bg-amber-500 text-white' : 'bg-gray-200 text-gray-500') }}">
 @if($step['done'])
 <i class="fa-solid fa-check"></i>
 @else
 {{ $i + 1 }}
 @endif
 </span>
 <div class="min-w-0">
 <p class="text-[11px] font-bold {{ $step['done'] ? 'text-emerald-800' : ($step['active'] ? 'text-amber-800' : 'text-gray-500') }}">{{ $step['label'] }}</p>
 <p class="text-[10px] text-gray-400 truncate">{{ $step['hint'] }}</p>
 </div>
 </div>
 @endforeach
 </div>
 </div>

 <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
 <!-- Kolom Kiri: Tahapan Produksi + Dokumentasi Foto Workshop -->
 <div class="xl:col-span-7 space-y-5">
 <div class="space-y-4">
 <h3 class="text-sm font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-list-check text-primary mr-2"></i> Tahapan Produksi &amp; Pengecekan
 </h3>

 @forelse($order->milestones as $milestone)
 @php
 $done = $milestone->progress_percent >= 100;
 $active = ! $done && $milestone->progress_percent > 0;
 $border = $done ? 'border-emerald-500' : ($active ? 'border-amber-500' : 'border-gray-300');
 $badge = $done ? 'bg-emerald-100 text-emerald-700' : ($active ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-500');
 $stageTitle = str_replace('Pemeriksaan Kendali Mutu (QC)', 'Pengecekan Akhir Barang', $milestone->stage_name);
 @endphp
 <div class="bg-white p-5 rounded-xl border-l-4 {{ $border }} border border-gray-100 shadow-sm space-y-2 {{ $done ? '' : ($active ? 'ring-1 ring-amber-500/30' : 'opacity-90') }}">
 <div class="flex items-center justify-between">
 <div class="flex items-center space-x-3">
 <span class="w-7 h-7 {{ $done ? 'bg-emerald-100 text-emerald-600' : ($active ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500') }} rounded-full flex items-center justify-center font-bold text-xs">
 @if($done)
 <i class="fa-solid fa-check"></i>
 @else
 {{ $milestone->stage_order }}
 @endif
 </span>
 <div>
 <h4 class="font-bold text-xs text-gray-900">Tahap {{ $milestone->stage_order }}: {{ $stageTitle }}</h4>
 <p class="text-[10px] text-gray-400">
 {{ $milestone->target_date ? 'Target: ' . $milestone->target_date->format('d M Y') : 'Belum ada target tanggal' }}
 @if($milestone->is_approved_by_designer) &bull; Disetujui Desainer @endif
 </p>
 </div>
 </div>
 <span class="text-[10px] {{ $badge }} font-bold px-2.5 py-1 rounded-full">
 {{ $done ? 'Selesai 100%' : 'Progres: ' . $milestone->progress_percent . '%' }}
 </span>
 </div>
 @if($milestone->qc_notes)
 <p class="text-xs text-gray-600 pl-10">{{ $milestone->qc_notes }}</p>
 @endif
 <div class="pl-10">
 <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
 <div class="{{ $done ? 'bg-emerald-500' : 'bg-amber-500' }} h-1.5 rounded-full" style="width: {{ $milestone->progress_percent }}%"></div>
 </div>
 </div>
 </div>
 @empty
 <div class="bg-white p-8 rounded-xl border border-gray-100 text-center text-xs text-gray-500">
 Tahapan produksi belum tersedia.
 </div>
 @endforelse
 </div>

 <!-- Foto Dokumentasi & Catatan Workshop (dipindah ke kiri agar tinggi seimbang) -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex items-center justify-between">
 <h3 class="text-sm font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-camera text-primary mr-2"></i> Foto Dokumentasi Workshop
 </h3>
 <span class="text-[10px] bg-primary/10 text-primary font-bold px-2.5 py-0.5 rounded-full">
 {{ $order->milestones->whereNotNull('photo_url')->count() }} Foto
 </span>
 </div>

 <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
 @forelse($order->milestones->whereNotNull('photo_url') as $milestone)
 <div class="space-y-1">
 <a href="{{ asset('storage/' . $milestone->photo_url) }}" target="_blank" class="block rounded-xl overflow-hidden aspect-square border border-gray-100 group relative bg-gray-50">
 <img src="{{ asset('storage/' . $milestone->photo_url) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
 <span class="absolute bottom-1.5 left-1.5 bg-black/70 text-white text-[9px] font-semibold px-1.5 py-0.5 rounded">Tahap {{ $milestone->stage_order }}</span>
 </a>
 <p class="text-[10px] text-gray-500 truncate">{{ str_replace('Pemeriksaan Kendali Mutu (QC)', 'Pengecekan Akhir Barang', $milestone->stage_name) }}</p>
 </div>
 @empty
 <div class="col-span-2 sm:col-span-3 text-center text-gray-400 py-5 text-xs">
 <i class="fa-solid fa-image text-2xl mb-2 block"></i>
 Belum ada foto pengecekan dari mitra workshop.
 </div>
 @endforelse
 </div>

 <!-- Catatan Pengecekan -->
 <div class="pt-4 border-t border-gray-100 space-y-2">
 <p class="text-[11px] font-bold text-gray-700 uppercase tracking-wider">Catatan Pengecekan Workshop:</p>
 <div class="space-y-1.5 text-xs">
 @forelse($order->milestones->whereNotNull('qc_notes') as $milestone)
 <div class="flex items-start justify-between gap-3 p-2.5 bg-emerald-50 text-emerald-800 rounded-lg">
 <span><i class="fa-solid fa-circle-check text-emerald-600 mr-2"></i> {{ $milestone->qc_notes }}</span>
 <span class="font-bold text-[10px] whitespace-nowrap">Tahap {{ $milestone->stage_order }}</span>
 </div>
 @empty
 <p class="text-xs text-gray-400">Belum ada catatan pengecekan.</p>
 @endforelse
 </div>
 </div>
 </div>
 </div>

 <!-- Kolom Kanan (Sticky): 3 Kartu Aksi & Status -->
 <div class="xl:col-span-5 xl:sticky xl:top-24 space-y-5">
 <!-- 1. Pelunasan Tahap 2 -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex items-center space-x-3">
 <div class="w-10 h-10 rounded-xl {{ $finalPaid ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} flex items-center justify-center text-lg">
 <i class="fa-solid {{ $finalPaid ? 'fa-lock' : 'fa-wallet' }}"></i>
 </div>
 <div>
 <h4 class="font-bold text-sm text-gray-900">Pelunasan Tahap 2 (50%)</h4>
 <p class="text-[11px] text-gray-500">
 @if($order->remaining_amount > 0)
 Sisa tagihan: <b class="text-gray-800">Rp {{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</b>
 @else
 Seluruh pembayaran sudah ditahan aman oleh sistem Decor.
 @endif
 </p>
 </div>
 </div>

 @if($order->payment_status === 'DP_HELD')
 @if($allMilestonesDone)
 @php
 $vaSuffix = str_pad((string) ($order->id * 73 + 41), 6, '0', STR_PAD_LEFT);
 $vaBanks = [
 'bca' => [
 'name' => 'BCA Virtual Account',
 'number' => '8820 1' . substr($vaSuffix, 0, 3) . ' ' . substr($vaSuffix, 3, 3) . '9',
 'steps' => [
 'Buka aplikasi <b>m-BCA</b> (BCA mobile) lalu pilih menu <b>m-Transfer</b>.',
 'Pilih <b>BCA Virtual Account</b>, lalu masukkan Nomor VA di atas.',
 'Periksa kembali rincian tagihan pelunasan & nama <b>PT Decor Interior Indonesia</b>, lalu klik <b>OK</b>.',
 'Masukkan PIN m-BCA Anda untuk menyelesaikan pembayaran.',
 ],
 ],
 'mandiri' => [
 'name' => 'Mandiri Virtual Account',
 'number' => '8900 8' . substr($vaSuffix, 0, 3) . ' ' . substr($vaSuffix, 3, 3) . '2',
 'steps' => [
 'Buka aplikasi <b>Livin’ by Mandiri</b> lalu pilih menu <b>Bayar</b>.',
 'Cari penyedia jasa <b>DECOR</b> atau masukkan Nomor VA di atas.',
 'Periksa kembali rincian tagihan pelunasan dan klik <b>Lanjut Bayar</b>.',
 'Masukkan PIN Livin’ Anda untuk menyelesaikan transaksi.',
 ],
 ],
 'bni' => [
 'name' => 'BNI Virtual Account',
 'number' => '8277 0' . substr($vaSuffix, 0, 3) . ' ' . substr($vaSuffix, 3, 3) . '5',
 'steps' => [
 'Buka aplikasi <b>wondr by BNI</b> / BNI Mobile Banking, lalu pilih menu <b>Transfer</b>.',
 'Pilih <b>Virtual Account Billing</b> dan masukkan Nomor VA di atas.',
 'Pastikan nominal tagihan pelunasan sudah sesuai lalu lanjutkan.',
 'Masukkan PIN transaksi Anda untuk menyelesaikan pembayaran.',
 ],
 ],
 ];
 @endphp
 <form method="POST" action="{{ b2b_route('designer.b2b.milestone.pay_final', $order) }}" enctype="multipart/form-data" class="space-y-3.5">
 @csrf
 <div class="space-y-2.5">
 <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">Pilih Virtual Account</p>
 <div class="grid grid-cols-3 gap-2">
 <button type="button" data-va-bank="bca" class="va-bank-btn h-11 rounded-xl border-2 border-primary bg-primary/5 flex items-center justify-center px-2 transition-all cursor-pointer" title="BCA Virtual Account">
 <svg viewBox="0 0 80 24" class="h-4 w-auto" aria-label="BCA">
 <text x="40" y="18" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="800" font-size="18" fill="#0060AF" letter-spacing="1">BCA</text>
 </svg>
 </button>
 <button type="button" data-va-bank="mandiri" class="va-bank-btn h-11 rounded-xl border border-gray-200 bg-white hover:border-primary/50 flex items-center justify-center px-2 transition-all cursor-pointer" title="Mandiri Virtual Account">
 <svg viewBox="0 0 110 26" class="h-4 w-auto" aria-label="Mandiri">
 <path d="M56 5 Q78 0 98 6 Q79 4 56 8 Z" fill="#FDB813"/>
 <text x="55" y="21" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="700" font-size="14" fill="#003D79" letter-spacing="-0.3">mandiri</text>
 </svg>
 </button>
 <button type="button" data-va-bank="bni" class="va-bank-btn h-11 rounded-xl border border-gray-200 bg-white hover:border-primary/50 flex items-center justify-center px-2 transition-all cursor-pointer" title="BNI Virtual Account">
 <svg viewBox="0 0 80 24" class="h-4 w-auto" aria-label="BNI">
 <text x="32" y="18" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="800" font-size="17" fill="#005E6A" letter-spacing="0.5">BNI</text>
 <rect x="57" y="5" width="7" height="14" rx="1.5" fill="#F15A23"/>
 </svg>
 </button>
 </div>

 <div class="p-3.5 bg-[#FAF8F6] rounded-xl border border-gray-200/80 space-y-2.5">
 <div class="flex items-center justify-between gap-2">
 <span id="va-bank-label" class="text-[10px] font-bold uppercase tracking-wider text-gray-500">BCA Virtual Account</span>
 <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Otomatis</span>
 </div>
 <div class="flex items-center justify-between gap-2">
 <div>
 <p id="va-number-display" class="text-sm font-bold text-gray-900 tracking-wider font-mono">{{ $vaBanks['bca']['number'] }}</p>
 <p class="text-[11px] text-gray-500 mt-0.5">a.n. PT Decor Interior Indonesia</p>
 </div>
 <button type="button" id="copy-va-btn" class="h-8 px-2.5 rounded-lg bg-white border border-gray-200 hover:border-primary text-[11px] font-semibold text-gray-700 hover:text-primary inline-flex items-center gap-1 transition-colors shrink-0 cursor-pointer">
 <i class="fa-regular fa-copy"></i><span>Salin</span>
 </button>
 </div>

 <div class="pt-2 border-t border-gray-200/70">
 <button type="button" id="toggle-va-tips" class="w-full flex items-center justify-between text-[11px] font-semibold text-primary hover:text-[#8C4E1E] transition-colors cursor-pointer">
 <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-circle-question"></i> Cara Pembayaran Virtual Account</span>
 <i id="va-tips-chevron" class="fa-solid fa-chevron-down text-[10px] transition-transform"></i>
 </button>
 <ol id="va-tips-list" class="hidden mt-2.5 space-y-1.5 text-[11px] text-gray-600 list-decimal list-inside leading-relaxed bg-white p-3 rounded-lg border border-gray-100">
 @foreach($vaBanks['bca']['steps'] as $stepText)
 <li>{!! $stepText !!}</li>
 @endforeach
 </ol>
 </div>
 </div>
 </div>

 <div>
 <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Bukti Transfer Pelunasan (Opsional)</label>
 <label for="final-proof-input" class="flex flex-col items-center justify-center gap-1 p-3.5 rounded-xl border border-dashed border-primary/40 bg-[#FAF8F6] hover:bg-primary/5 cursor-pointer transition-colors text-center">
 <i class="fa-solid fa-cloud-arrow-up text-primary text-base"></i>
 <span id="final-proof-label" class="text-xs font-semibold text-gray-700">Unggah bukti transfer</span>
 <span class="text-[10px] text-gray-400">JPG, PNG, atau PDF (maks. 5MB)</span>
 <input id="final-proof-input" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" class="hidden">
 </label>
 </div>

 <button type="submit" class="w-full h-11 bg-emerald-600 hover:bg-emerald-700 text-white px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-sm cursor-pointer">
 Bayar Pelunasan via Decor <i class="fa-solid fa-lock ml-2"></i>
 </button>
 </form>

 <script>
 (function() {
 const vaData = @json($vaBanks);
 const btns = document.querySelectorAll('.va-bank-btn');
 const labelEl = document.getElementById('va-bank-label');
 const numEl = document.getElementById('va-number-display');
 const tipsList = document.getElementById('va-tips-list');
 const copyBtn = document.getElementById('copy-va-btn');
 const toggleTipsBtn = document.getElementById('toggle-va-tips');
 const chevron = document.getElementById('va-tips-chevron');
 const fileInput = document.getElementById('final-proof-input');
 const fileLabel = document.getElementById('final-proof-label');

 btns.forEach(btn => {
 btn.addEventListener('click', () => {
 const key = btn.dataset.vaBank;
 const info = vaData[key];
 if (!info) return;
 btns.forEach(b => {
 b.classList.remove('border-2', 'border-primary', 'bg-primary/5');
 b.classList.add('border', 'border-gray-200', 'bg-white');
 });
 btn.classList.remove('border', 'border-gray-200', 'bg-white');
 btn.classList.add('border-2', 'border-primary', 'bg-primary/5');
 if (labelEl) labelEl.textContent = info.name;
 if (numEl) numEl.textContent = info.number;
 if (tipsList) tipsList.innerHTML = info.steps.map(s => '<li>' + s + '</li>').join('');
 });
 });

 if (toggleTipsBtn && tipsList) {
 toggleTipsBtn.addEventListener('click', () => {
 tipsList.classList.toggle('hidden');
 chevron?.classList.toggle('rotate-180');
 });
 }

 if (copyBtn && numEl) {
 copyBtn.addEventListener('click', () => {
 const raw = numEl.textContent.replace(/\s+/g, '');
 navigator.clipboard?.writeText(raw);
 copyBtn.innerHTML = '<i class="fa-solid fa-check text-emerald-600"></i><span>Tersalin</span>';
 setTimeout(() => {
 copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i><span>Salin</span>';
 }, 1800);
 });
 }

 if (fileInput && fileLabel) {
 fileInput.addEventListener('change', () => {
 fileLabel.textContent = fileInput.files?.[0]?.name || 'Unggah bukti transfer';
 });
 }
 })();
 </script>
 @else
 <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl p-3">
 Pelunasan dapat dilakukan setelah seluruh 5 tahap produksi mencapai 100% dan lolos pengecekan.
 </p>
 @endif
 @elseif($order->payment_status === 'FULL_HELD')
 <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5 space-y-1.5">
 <div class="flex items-center justify-between">
 <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Dana Ditahan Sistem</span>
 <span class="bg-emerald-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-full">LUNAS</span>
 </div>
 <p class="text-lg font-bold text-emerald-700">Rp {{ number_format((float) $order->escrow_balance, 0, ',', '.') }}</p>
 <p class="text-[11px] text-emerald-700/80">
 Disetor {{ $order->settled_at?->format('d M Y, H:i') ?? '-' }} WIB &bull; 100% dana aman, menunggu pengiriman &amp; konfirmasi terima barang.
 </p>
 </div>
 @elseif($order->payment_status === 'RELEASED_TO_SELLER')
 <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5 space-y-1.5">
 <div class="flex items-center justify-between">
 <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Dana Diteruskan ke Mitra</span>
 <span class="bg-emerald-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-full">SELESAI</span>
 </div>
 <p class="text-[11px] text-emerald-700/80">Dana telah diteruskan ke mitra workshop setelah penerimaan barang dikonfirmasi.</p>
 </div>
 @else
 <p class="text-xs text-gray-500">DP belum disetor.</p>
 @endif
 </div>

 <!-- 2. Status Pengiriman -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex items-center justify-between gap-3">
 <div class="flex items-center space-x-3">
 <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
 <i class="fa-solid fa-truck-fast"></i>
 </div>
 <div>
 <h4 class="font-bold text-sm text-gray-900">Status Pengiriman</h4>
 <p class="text-[11px] text-gray-500">
 {{ $delivery?->surat_jalan_number ?? 'Surat Jalan belum diterbitkan' }}
 </p>
 </div>
 </div>
 @if($delivery)
 <span class="{{ $deliveryStatus['class'] }} text-[9px] font-bold px-2.5 py-1 rounded-full whitespace-nowrap">{{ $deliveryStatus['label'] }}</span>
 @endif
 </div>

 @if($delivery)
 <div class="grid grid-cols-2 gap-3 text-xs">
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Kurir / Ekspedisi</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $delivery->courier_service ?: '-' }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Tanggal Kirim</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $delivery->delivery_date?->format('d M Y') ?? '-' }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Driver</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $delivery->driver_name ?: '-' }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Plat Kendaraan</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $delivery->vehicle_plate ?: '-' }}</p>
 </div>
 <div class="col-span-2 p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Alamat Tujuan</p>
 <p class="font-medium text-gray-700 mt-0.5">{{ $delivery->destination_address }}</p>
 </div>
 </div>
 @elseif($released)
 <p class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl p-3">
 Pengiriman dan konfirmasi penerimaan barang sudah selesai. Dana telah diteruskan ke mitra workshop.
 </p>
 @elseif($awaitingDelivery)
 <p class="text-xs text-blue-700 bg-blue-50 border border-blue-200 rounded-xl p-3">
 <i class="fa-solid fa-clock mr-1"></i>
 Mitra workshop sedang menyiapkan barang dan menerbitkan Surat Jalan. Detail kurir akan muncul di sini setelah dokumen dibuat.
 </p>
 @else
 <p class="text-xs text-gray-500 bg-gray-50 border border-gray-200 rounded-xl p-3">
 Surat Jalan akan diterbitkan mitra workshop setelah pelunasan tahap 2 diterima.
 </p>
 @endif
 </div>

 <!-- 3. Konfirmasi Terima Barang -->
 @if($isShipped)
 <div class="bg-gradient-to-br from-[#8A5229] to-[#B5733A] p-6 rounded-xl text-white space-y-4 shadow-md">
 <div class="flex items-center space-x-3">
 <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg">
 <i class="fa-solid fa-box-open"></i>
 </div>
 <div>
 <h4 class="font-bold text-sm">Barang Sudah Tiba di Lokasi?</h4>
 <p class="text-[11px] text-white/85">Konfirmasi Penerimaan &amp; Pencairan Dana</p>
 </div>
 </div>
 <p class="text-xs text-white/90 leading-relaxed">
 Ketika barang tiba di {{ $rfq->delivery_address ? \Illuminate\Support\Str::limit($rfq->delivery_address, 60) : 'lokasi proyek' }}, cek kondisi fisik barang lalu konfirmasi penerimaan untuk meneruskan dana ke mitra workshop.
 </p>
 <a href="{{ b2b_route('designer.b2b.bast', $order) }}" class="w-full h-11 bg-white hover:bg-gray-100 text-primary px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-sm">
 {{ $released ? 'Lihat Bukti Terima Barang' : 'Cek & Konfirmasi Terima Barang' }}
 <i class="fa-solid fa-arrow-right ml-2"></i>
 </a>
 </div>
 @else
 <div class="bg-white p-6 rounded-xl border border-gray-200/80 shadow-sm space-y-3.5">
 <div class="flex items-center space-x-3">
 <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center text-lg">
 <i class="fa-solid {{ $awaitingDelivery ? 'fa-clock' : 'fa-box-open' }}"></i>
 </div>
 <div>
 <h4 class="font-bold text-sm text-gray-800">{{ $awaitingDelivery ? 'Menunggu Pengiriman Mitra' : 'Konfirmasi Penerimaan Belum Tersedia' }}</h4>
 <p class="text-[11px] text-gray-500">{{ $awaitingDelivery ? 'Aktif setelah barang tiba di lokasi' : 'Selesaikan produksi & pelunasan dahulu' }}</p>
 </div>
 </div>
 <p class="text-xs text-gray-500 leading-relaxed">
 @if($awaitingDelivery)
 Pelunasan sudah diterima sistem. Mitra workshop kini menyiapkan pengiriman &amp; Surat Jalan. Tombol konfirmasi akan aktif otomatis setelah barang tiba di lokasi proyek.
 @else
 Konfirmasi penerimaan barang hanya dapat dilakukan setelah seluruh produksi selesai, pelunasan dibayar, dan barang dikirim ke lokasi proyek.
 @endif
 </p>
 <span class="w-full h-10 bg-gray-100 text-gray-400 border border-gray-200 px-4 rounded-xl font-bold text-xs flex items-center justify-center cursor-not-allowed">
 <i class="fa-solid {{ $awaitingDelivery ? 'fa-clock' : 'fa-lock' }} mr-2"></i> {{ $awaitingDelivery ? 'Menunggu Surat Jalan' : 'Belum Dapat Dikonfirmasi' }}
 </span>
 </div>
 @endif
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
