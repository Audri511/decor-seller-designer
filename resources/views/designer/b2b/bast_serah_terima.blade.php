<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Konfirmasi Terima Barang & Pencairan Dana</title>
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

 /* KHUSUS CETAK DOKUMEN BAST RESMI */
 @media print {
 @page {
 size: A4 portrait;
 margin: 12mm;
 }
 body {
 background: #ffffff !important;
 color: #000000 !important;
 -webkit-print-color-adjust: exact !important;
 print-color-adjust: exact !important;
 }
 #sidebar, header, .no-print, button, #right-column, #header-banner, #escrow-summary-cards {
 display: none !important;
 }
 #main-content {
 margin-left: 0 !important;
 padding: 0 !important;
 min-height: auto !important;
 }
 .page-container {
 padding: 0 !important;
 max-width: 100% !important;
 }
 #bast-document {
 width: 100% !important;
 max-width: 100% !important;
 box-shadow: none !important;
 border: 2px solid #000000 !important;
 padding: 24px !important;
 border-radius: 0 !important;
 page-break-inside: avoid;
 }
 #bast-document table {
 border-collapse: collapse !important;
 }
 #bast-document th, #bast-document td {
 border: 1px solid #444444 !important;
 color: #000000 !important;
 }
 }
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('designer.partials.sidebar')

 <!-- Main Content -->
 <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
 <!-- Topbar Header -->
 <header class="h-16 bg-primary flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-40 shadow-sm text-white no-print">
 <div class="flex items-center space-x-3 sm:space-x-4">
 <button id="toggle-sidebar" class="text-white hover:text-gray-200 focus:outline-none">
 <i class="fa-solid fa-bars text-lg"></i>
 </button>
 <div class="flex items-center space-x-2 text-xs">
 <a href="{{ b2b_route('designer.b2b.katalog') }}" class="text-white/80 hover:text-white hidden sm:inline">Mitra Produksi</a>
 <span class="text-white/50 hidden sm:inline">/</span>
 <a href="{{ b2b_route('designer.b2b.milestone', $order) }}" class="text-white/80 hover:text-white hidden sm:inline">{{ $order->rfq->project_name }}</a>
 <span class="text-white/50 hidden sm:inline">/</span>
 <span class="font-bold text-white">Konfirmasi Terima Barang</span>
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
 $bast = $order->bast;
 $displayItems = ($quotation && !empty($quotation->items)) ? $quotation->items : ($rfq->items ?? []);
 $totalUnits = collect($displayItems)->sum('qty');
 $dpAmount = (float) ($quotation->dp_amount ?? 0);
 $totalAmount = (float) $order->total_amount;
 $remainingAmount = max($totalAmount - $dpAmount, 0);
 @endphp

 <div class="page-container p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl">
 @if(session('success'))
 <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-xs font-semibold no-print">
 <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
 </div>
 @endif
 @if($errors->any())
 <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-xs no-print">
 <ul class="list-disc list-inside space-y-0.5">
 @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
 </ul>
 </div>
 @endif

 <!-- Header Bar -->
 <div id="header-banner" class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 no-print">
 <div>
 <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
 <span class="{{ $bast?->signed_at ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} text-[10px] font-bold px-3 py-1 rounded-full tracking-wide">
 <i class="fa-solid fa-check-double mr-1"></i>
 {{ $bast?->signed_at ? 'Barang Sudah Diterima' : 'Menunggu Konfirmasi Penerimaan' }}
 </span>
 @if($bast?->bast_number)
 <span class="text-xs text-gray-400">No. Dokumen: {{ $bast->bast_number }}</span>
 @endif
 </div>
 <h2 class="text-xl font-bold text-gray-900">Konfirmasi Terima Barang: {{ $rfq->project_name }}</h2>
 <p class="text-xs text-gray-500 mt-0.5">
 Lokasi: <b class="text-gray-700">{{ $rfq->delivery_address ? \Illuminate\Support\Str::limit($rfq->delivery_address, 70) : '-' }}</b>
 &bull; Mitra Workshop: <b class="text-primary">{{ $seller->store_name }}</b>
 </p>
 </div>

 <div class="flex items-center shrink-0">
 <button onclick="window.print()" class="h-10 px-4 rounded-xl bg-primary text-white text-xs font-bold hover:bg-[#8C4E1E] transition-all shadow-sm inline-flex items-center cursor-pointer">
 <i class="fa-solid fa-print mr-2"></i> Cetak Bukti Terima (A4)
 </button>
 </div>
 </div>

 <!-- Ringkasan Pembayaran -->
 <div id="escrow-summary-cards" class="grid grid-cols-1 md:grid-cols-3 gap-6 no-print">
 <!-- Tahap 1: DP -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-2">
 <div class="flex items-center justify-between">
 <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tahap 1 (DP {{ $quotation->dp_percentage ?? 0 }}%)</span>
 <span class="{{ $order->dp_paid_at ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }} text-[9px] font-bold px-2.5 py-0.5 rounded-full">
 {{ $order->dp_paid_at ? 'Telah Disetor' : 'Belum Disetor' }}
 </span>
 </div>
 <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($dpAmount, 0, ',', '.') }}</p>
 <p class="text-[11px] text-gray-500">Disetor ke sistem Decor saat penawaran disetujui.</p>
 </div>

 <!-- Tahap 2: Pelunasan -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-2">
 <div class="flex items-center justify-between">
 <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tahap 2 (Pelunasan)</span>
 <span class="{{ $order->payment_status === 'RELEASED_TO_SELLER' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} text-[9px] font-bold px-2.5 py-0.5 rounded-full">
 {{ $order->payment_status === 'RELEASED_TO_SELLER' ? 'Diteruskan ke Mitra' : 'Menunggu Konfirmasi' }}
 </span>
 </div>
 <p class="text-2xl font-bold text-emerald-600">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</p>
 <p class="text-[11px] text-gray-500">Diteruskan ke rekening mitra workshop setelah Anda konfirmasi terima barang.</p>
 </div>

 <!-- Total Nilai Proyek -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-2">
 <div class="flex items-center justify-between">
 <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Nilai Proyek</span>
 <span class="bg-primary/10 text-primary text-[9px] font-bold px-2.5 py-0.5 rounded-full">
 {{ $totalUnits ?: count($displayItems) }} Unit
 </span>
 </div>
 <p class="text-2xl font-bold text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>
 <p class="text-[11px] text-gray-500">Mencakup {{ $totalUnits ?: count($displayItems) }} unit furnitur kustom.</p>
 </div>
 </div>

 <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
 <!-- Kolom Kiri: Dokumen Bukti Terima Barang & Ceklis Pengecekan -->
 <form id="bast-document" method="POST" action="{{ b2b_route('designer.b2b.bast.sign', $order) }}" enctype="multipart/form-data" class="xl:col-span-8 bg-white p-4 sm:p-8 rounded-xl border border-gray-100 shadow-sm space-y-6">
 @csrf

 <div class="border-b-2 border-gray-900 pb-6 flex items-start justify-between">
 <div>
 <span class="text-xs font-bold text-primary uppercase tracking-widest">DOKUMEN RESMI PENERIMAAN</span>
 <h3 class="text-base sm:text-lg font-bold text-gray-900 mt-1">BUKTI TERIMA BARANG PROYEK</h3>
 <p class="text-xs text-gray-500 font-mono mt-0.5">NOMOR: {{ $bast->bast_number ?? 'Otomatis dibuat saat dikonfirmasi' }}</p>
 </div>
 <div class="text-right">
 <span class="text-base sm:text-lg font-bold tracking-widest text-primary uppercase">DECOR</span>
 <p class="text-[10px] text-gray-400">Terverifikasi Sistem Decor</p>
 </div>
 </div>

 <p class="text-xs text-gray-600 leading-relaxed">
 Pada hari ini, <b>{{ ($bast?->signed_at ?? now())->locale('id')->translatedFormat('l, d F Y') }}</b>,
 bertempat di {{ $rfq->delivery_address ?: 'lokasi proyek' }}, pihak Desainer Interior telah melakukan pengecekan fisik menyeluruh
 terhadap seluruh barang kiriman dari mitra workshop <b>{{ $seller->store_name }}</b>.
 </p>

 <!-- Rincian Item -->
 <div class="space-y-3">
 <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Rincian {{ $totalUnits ?: count($displayItems) }} Unit Furnitur:</h4>
 <div class="overflow-x-auto border border-gray-200 rounded-xl">
 <table class="w-full text-left text-xs min-w-[500px]">
 <thead class="bg-gray-100 text-gray-600 font-bold border-b border-gray-200">
 <tr>
 <th class="p-3">Item Furnitur</th>
 <th class="p-3 text-center">Jumlah</th>
 <th class="p-3">Keterangan / Harga Satuan</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100">
 @forelse(collect($displayItems) as $item)
 <tr>
 <td class="p-3 font-bold text-gray-900">{{ $item['name'] ?? 'Item furnitur' }}</td>
 <td class="p-3 text-center font-bold">{{ $item['qty'] ?? 0 }} {{ $item['unit'] ?? 'Unit' }}</td>
 <td class="p-3 text-gray-600">
 {{ !empty($item['note']) ? $item['note'] : (isset($item['unit_price']) ? 'Rp ' . number_format((float) $item['unit_price'], 0, ',', '.') . ' / unit' : '-') }}
 </td>
 </tr>
 @empty
 <tr><td colspan="3" class="p-4 text-center text-gray-500">Tidak ada rincian item.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>

 <!-- Ceklis Pengecekan Fisik -->
 @php
 $filteredChecklist = collect($checklist)
 ->reject(fn ($row) => str_contains(strtolower($row['label'] ?? ''), 'perakitan') || str_contains(strtolower($row['label'] ?? ''), 'area kerja'))
 ->values()
 ->map(function ($row) {
 $label = str_replace(
 [
 'sesuai sampel yang disetujui',
 'sesuai BoQ',
 'Dokumentasi foto hasil instalasi lengkap',
 ],
 [
 'sesuai spesifikasi & referensi',
 'sesuai daftar pesanan',
 'Kemasan aman & dokumentasi foto barang diterima lengkap',
 ],
 $row['label'] ?? ''
 );
 return ['label' => $label, 'checked' => !empty($row['checked'])];
 });
 @endphp
 <div class="space-y-3">
 <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Ceklis Pengecekan Barang Saat Tiba:</h4>
 <div class="border border-gray-200 rounded-xl divide-y divide-gray-100">
 @foreach($filteredChecklist as $index => $row)
 <label class="flex items-center justify-between gap-4 p-3 text-xs hover:bg-gray-50 cursor-pointer">
 <span class="flex items-center space-x-3">
 <input type="hidden" name="inspection_checklist[{{ $index }}][checked]" value="0">
 <input type="checkbox" name="inspection_checklist[{{ $index }}][checked]" value="1"
 @checked(!empty($row['checked']))
 class="rounded border-gray-300 text-primary focus:ring-primary">
 <input type="hidden" name="inspection_checklist[{{ $index }}][label]" value="{{ $row['label'] }}">
 <span class="text-gray-700">{{ $row['label'] }}</span>
 </span>
 <span class="text-[10px] text-gray-400">Wajib</span>
 </label>
 @endforeach
 </div>
 </div>

 <!-- Pernyataan & Upload -->
 <div class="pt-6 border-t border-gray-100 space-y-4">
 <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Pernyataan &amp; Konfirmasi Desainer:</h4>

 <div class="p-4 bg-emerald-50/50 rounded-xl border border-emerald-200 text-xs text-gray-700 space-y-2">
 <p class="font-bold text-emerald-900 flex items-center">
 <i class="fa-solid fa-stamp text-emerald-600 mr-2 text-base"></i> Konfirmasi Penerimaan Barang
 </p>
 <p class="text-[11px] leading-relaxed">
 Dengan menandatangani dokumen ini, saya <b>{{ auth()->user()->full_name ?? 'Desainer' }}</b> menyatakan bahwa seluruh
 <b>{{ $totalUnits ?: count($displayItems) }} unit</b> pesanan furnitur telah diterima sesuai spesifikasi pesanan, dan menyetujui
 sistem Decor untuk meneruskan sisa dana <b>Rp {{ number_format($remainingAmount, 0, ',', '.') }}</b>
 kepada mitra workshop <b>{{ $seller->store_name }}</b>.
 </p>
 </div>

 @if($bast?->signed_at)
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 text-center text-xs pt-2">
 <div class="p-4 bg-gray-50 rounded-xl space-y-3">
 <p class="text-gray-500">Mitra Workshop (Pengirim):</p>
 <div class="h-12 flex items-center justify-center font-bold text-primary">{{ $seller->store_name }}</div>
 <p class="font-bold text-gray-900">{{ $seller->store_name }}</p>
 </div>
 <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-300 space-y-3">
 <p class="text-emerald-800 font-bold">Desainer Interior (Penerima):</p>
 <div class="h-12 flex items-center justify-center">
 @if($bast->designer_signature_url)
 <img src="{{ asset('storage/' . $bast->designer_signature_url) }}" alt="Tanda tangan" class="h-12 object-contain">
 @else
 <span class="font-bold text-emerald-700">✓ Ditandatangani Digital</span>
 @endif
 </div>
 <p class="font-bold text-gray-900">{{ auth()->user()->full_name ?? 'Desainer' }}</p>
 </div>
 </div>
 <div class="pt-2 text-center text-xs font-bold {{ $bast->is_accepted ? 'text-emerald-700' : 'text-red-600' }}">
 {{ $bast->is_accepted ? 'Penerimaan barang disetujui — dana telah diteruskan ke mitra workshop.' : 'Diterima dengan catatan perbaikan.' }}
 ({{ $bast->signed_at->format('d M Y H:i') }})
 </div>
 @else
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
 <div class="space-y-1.5">
 <div class="flex items-center justify-between">
 <label class="block font-bold text-gray-700">Tanda Tangan Digital *</label>
 <button type="button" id="bast-sig-clear" class="text-[11px] font-semibold text-gray-400 hover:text-primary transition-colors cursor-pointer">
 <i class="fa-solid fa-eraser mr-1"></i> Hapus
 </button>
 </div>
 <div class="rounded-xl border border-dashed border-primary/40 bg-[#FAF8F6] p-1.5">
 <canvas id="bast-signature-canvas" class="w-full bg-white rounded-lg touch-none cursor-crosshair" style="height: 120px;"></canvas>
 </div>
 <p id="bast-sig-hint" class="text-[10px] text-gray-400">Gambar tanda tangan langsung dengan mouse atau trackpad.</p>
 <p id="bast-sig-error" class="hidden text-[11px] text-red-600 font-semibold">Silakan gambar tanda tangan Anda terlebih dahulu.</p>
 <input id="bast-signature-input" type="file" name="signature" accept=".png,.jpg,.jpeg" class="sr-only">
 </div>
 <div class="space-y-1.5 flex flex-col">
 <label class="block font-bold text-gray-700">Unggah Foto Barang Diterima *</label>
 <label for="bast-photo-input" class="flex-1 min-h-[132px] flex flex-col items-center justify-center gap-1.5 p-4 rounded-xl border border-dashed border-primary/40 bg-[#FAF8F6] hover:bg-primary/5 cursor-pointer transition-colors text-center">
 <i class="fa-solid fa-camera text-primary text-lg"></i>
 <span id="bast-photo-label" class="text-xs font-semibold text-gray-700 truncate max-w-full">Pilih foto barang diterima</span>
 <span class="text-[10px] text-gray-400">JPG atau PNG (maks. 5MB)</span>
 <input id="bast-photo-input" type="file" name="photo_installed" accept=".jpg,.jpeg,.png" required class="sr-only">
 </label>
 </div>
 <div class="space-y-1.5 sm:col-span-2">
 <label class="font-bold text-gray-700">Hasil Pengecekan Barang *</label>
 <select name="is_accepted" class="w-full h-10 border border-gray-200 rounded-xl px-3.5 bg-white focus:outline-none focus:border-primary" required>
 <option value="1">Diterima — semua item sesuai &amp; kondisi baik</option>
 <option value="0">Ditolak — perlu perbaikan oleh mitra workshop</option>
 </select>
 </div>
 </div>

 <div class="pt-2">
 <button type="submit" class="w-full h-12 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-md space-x-2 cursor-pointer">
 <i class="fa-solid fa-check-circle text-base"></i>
 <span>Konfirmasi Terima Barang &amp; Teruskan Dana (Rp {{ number_format($remainingAmount, 0, ',', '.') }})</span>
 </button>
 </div>

 <script>
 (function() {
 const form = document.getElementById('bast-document');
 const canvas = document.getElementById('bast-signature-canvas');
 const clearBtn = document.getElementById('bast-sig-clear');
 const sigInput = document.getElementById('bast-signature-input');
 const sigError = document.getElementById('bast-sig-error');
 const photoInput = document.getElementById('bast-photo-input');
 const photoLabel = document.getElementById('bast-photo-label');

 if (photoInput && photoLabel) {
 photoInput.addEventListener('change', () => {
 photoLabel.textContent = photoInput.files?.[0]?.name || 'Pilih foto barang diterima';
 });
 }

 if (!canvas || !form || !sigInput) return;

 const ctx = canvas.getContext('2d');
 let drawing = false;
 let hasInk = false;
 let lastPoint = null;

 function initCanvas() {
 const dpr = window.devicePixelRatio || 1;
 const rect = canvas.getBoundingClientRect();
 if (!rect.width) return;
 canvas.width = Math.max(1, Math.round(rect.width * dpr));
 canvas.height = Math.max(1, Math.round(rect.height * dpr));
 ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
 ctx.lineWidth = 2.2;
 ctx.lineCap = 'round';
 ctx.lineJoin = 'round';
 ctx.strokeStyle = '#111827';
 }

 function pointFrom(e) {
 const rect = canvas.getBoundingClientRect();
 return { x: e.clientX - rect.left, y: e.clientY - rect.top };
 }

 requestAnimationFrame(initCanvas);

 canvas.addEventListener('pointerdown', (e) => {
 e.preventDefault();
 drawing = true;
 hasInk = true;
 sigError?.classList.add('hidden');
 lastPoint = pointFrom(e);
 ctx.beginPath();
 ctx.moveTo(lastPoint.x, lastPoint.y);
 ctx.lineTo(lastPoint.x + 0.1, lastPoint.y + 0.1);
 ctx.stroke();
 canvas.setPointerCapture?.(e.pointerId);
 });

 canvas.addEventListener('pointermove', (e) => {
 if (!drawing || !lastPoint) return;
 e.preventDefault();
 const p = pointFrom(e);
 ctx.beginPath();
 ctx.moveTo(lastPoint.x, lastPoint.y);
 ctx.lineTo(p.x, p.y);
 ctx.stroke();
 lastPoint = p;
 });

 ['pointerup', 'pointercancel', 'pointerleave'].forEach(ev => {
 canvas.addEventListener(ev, () => { drawing = false; });
 });

 clearBtn?.addEventListener('click', () => {
 ctx.clearRect(0, 0, canvas.width, canvas.height);
 hasInk = false;
 sigInput.value = '';
 });

 form.addEventListener('submit', (e) => {
 if (!hasInk) {
 e.preventDefault();
 sigError?.classList.remove('hidden');
 canvas.scrollIntoView({ behavior: 'smooth', block: 'center' });
 return;
 }
 if (sigInput.files && sigInput.files.length > 0) return;

 e.preventDefault();
 canvas.toBlob((blob) => {
 if (!blob) return;
 const dt = new DataTransfer();
 dt.items.add(new File([blob], 'tanda-tangan-desainer.png', { type: 'image/png' }));
 sigInput.files = dt.files;
 form.submit();
 }, 'image/png');
 });
 })();
 </script>
 @endif
 </div>
 </form>

 <!-- Kolom Kanan (Sticky): Foto Pemasangan & Garansi -->
 <div id="right-column" class="xl:col-span-4 xl:sticky xl:top-24 space-y-6 no-print">
 <!-- Foto Barang Diterima -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex items-center justify-between">
 <h4 class="text-xs font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-camera-retro text-primary mr-2"></i> Foto Barang Diterima
 </h4>
 <span class="text-[10px] {{ $bast?->photo_installed_url ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }} font-bold px-2.5 py-0.5 rounded-full">
 {{ $bast?->photo_installed_url ? 'Terlampir' : 'Belum Diunggah' }}
 </span>
 </div>

 @if($bast?->photo_installed_url)
 <div class="space-y-1">
 <div class="rounded-xl overflow-hidden aspect-video border border-gray-100">
 <img src="{{ asset('storage/' . $bast->photo_installed_url) }}" class="w-full h-full object-cover" alt="Foto barang diterima">
 </div>
 <p class="text-[10px] text-gray-500">Foto diunggah saat konfirmasi penerimaan {{ $bast->signed_at?->format('d M Y') }}.</p>
 </div>
 @else
 <div class="rounded-xl border-2 border-dashed border-gray-200 p-8 text-center text-xs text-gray-400">
 <i class="fa-solid fa-image text-3xl mb-2 block"></i>
 Foto barang yang diterima akan tampil di sini setelah Anda mengonfirmasi penerimaan.
 </div>
 @endif
 </div>

 <!-- Sertifikat Garansi Resmi -->
 <div class="bg-gradient-to-br from-[#8A5229] to-[#B5733A] p-6 rounded-xl text-white space-y-3.5 shadow-md">
 <div class="flex items-center space-x-3">
 <div class="w-10 h-10 rounded-xl bg-white/20 text-white flex items-center justify-center text-xl">
 <i class="fa-solid fa-award"></i>
 </div>
 <div>
 <h4 class="font-bold text-sm">Garansi Resmi</h4>
 <p class="text-[10px] text-white/80">Terproteksi Sistem Decor</p>
 </div>
 </div>
 <p class="text-xs text-white/90 leading-relaxed">
 {{ $quotation->warranty_notes ?: 'Ketentuan garansi konstruksi sesuai penawaran mitra workshop.' }}
 @if($bast?->signed_at)
 <br>Masa garansi aktif sejak {{ $bast->signed_at->format('d M Y') }}.
 @endif
 </p>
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
