<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Seller - Update Bank Info</title>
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
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">
 <main class="max-w-2xl mx-auto py-16 px-4 space-y-6">
 <div class="flex items-center justify-between">
 <a href="{{ route('seller.settings') }}" class="text-xs font-semibold text-gray-500 hover:text-primary transition-colors">
 <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Pengaturan
 </a>
 <span class="text-[10px] font-bold uppercase tracking-widest text-primary">Keamanan Keuangan</span>
 </div>

 <div class="bg-white p-8 sm:p-10 rounded-2xl border border-gray-200/80 shadow-sm space-y-6">
 <div>
 <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Rekening Pencairan</p>
 <h3 class="text-2xl font-bold tracking-tight text-gray-900">Pengaturan Rekening Bank</h3>
 <p class="text-sm text-gray-500 mt-1">Rekening ini digunakan untuk pencairan dana penjualan dan proyek B2B.</p>
 </div>

 <form class="space-y-5">
 <div class="space-y-1.5">
 <label class="text-xs font-semibold text-gray-700">Pilih Bank</label>
 <select class="w-full bg-[#FAF8F6] border border-gray-200 rounded-xl px-4 py-3 text-sm font-medium text-gray-800 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
 <option selected>Bank Central Asia (BCA)</option>
 <option>Bank Mandiri</option>
 <option>Bank Rakyat Indonesia (BRI)</option>
 </select>
 </div>
 <div class="space-y-1.5">
 <label class="text-xs font-semibold text-gray-700">Nomor Rekening</label>
 <input type="text" inputmode="numeric" value="{{ Auth::user()?->seller?->account_number ?: '8820419520' }}" placeholder="Contoh: 8820419520" class="w-full bg-[#FAF8F6] border border-gray-200 rounded-xl px-4 py-3 text-sm font-medium text-gray-800 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
 </div>
 <div class="space-y-1.5">
 <label class="text-xs font-semibold text-gray-700">Nama Pemilik Rekening</label>
 <input type="text" value="{{ Auth::user()?->seller?->store_name ?: 'Premium Decor Workshop' }}" placeholder="Nama lengkap sesuai buku tabungan" class="w-full bg-[#FAF8F6] border border-gray-200 rounded-xl px-4 py-3 text-sm font-medium text-gray-800 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
 </div>

 <button type="submit" class="w-full bg-primary text-white py-3.5 rounded-xl text-sm font-bold shadow-md shadow-primary/20 hover:bg-primary-dark transition-all">
 Simpan Detail Rekening
 </button>
 </form>
 </div>
 </main>
</body>
</html>