<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Seller - Notifications</title>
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
 .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
 .sidebar-transition { transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out; }
 @media (max-width: 767px) {
 #sidebar { transform: translateX(-100%); }
 #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
 #main-content { margin-left: 0 !important; }
 }
 @media (min-width: 768px) {
 #sidebar.sidebar-hidden { transform: translateX(-100%); }
 #main-content.main-expanded { margin-left: 0 !important; }
 }
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('seller.partials.sidebar')

 <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
 @include('seller.partials.header', ['title' => 'Notifikasi'])

 <div class="p-6 sm:p-8 space-y-6 flex-1 max-w-5xl w-full">
 <div class="flex justify-between items-end">
 <div>
 <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Notifikasi Toko</p>
 <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Pemberitahuan</h2>
 <p class="text-sm text-gray-500 mt-1">Pantau aktivitas pesanan, proyek produksi, dan status katalog toko Anda.</p>
 </div>
 </div>

 <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
 <div class="divide-y divide-gray-100">
 @forelse($notifications as $notification)
 @php
 $rawIcon = $notification->data['icon'] ?? 'fa-bell';
 $iconClass = str_starts_with($rawIcon, 'fa-') ? $rawIcon : 'fa-' . $rawIcon;
 $notifTitle = $notification->data['title'] ?? (($notification->data['type'] ?? '') == 'new_order' ? 'Pesanan Baru Masuk' : 'Informasi Sistem');
 @endphp
 <div class="p-6 hover:bg-[#FAF8F6] transition-all flex items-start space-x-5">
 <div class="w-11 h-11 rounded-xl bg-[#FAF1E8] flex items-center justify-center shrink-0">
 <i class="fa-solid {{ $iconClass }} text-primary text-lg"></i>
 </div>
 <div class="flex-1">
 <div class="flex justify-between items-start gap-4">
 <h4 class="text-sm font-bold text-gray-900 tracking-tight">
 {{ $notifTitle }}
 </h4>
 <span class="text-[11px] font-semibold text-gray-400 whitespace-nowrap">{{ $notification->created_at->locale('id')->diffForHumans() }}</span>
 </div>
 <p class="text-sm text-gray-600 mt-1 leading-relaxed">
 {{ $notification->data['message'] ?? 'Ada aktivitas baru di akun Anda.' }}
 </p>
 
 @if(isset($notification->data['order_id']))
 <div class="mt-4">
 <a href="{{ route('seller.orders.show', $notification->data['order_id']) }}" class="inline-flex items-center text-[10px] font-bold text-primary uppercase tracking-widest hover:opacity-70 transition-all">
 Lihat Detail Pesanan <i class="fa-solid fa-arrow-right ml-2 text-[8px]"></i>
 </a>
 </div>
 @endif
 </div>
 </div>
 @empty
 <div class="p-20 text-center">
 <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
 <i class="fa-regular fa-bell text-3xl text-gray-200"></i>
 </div>
 <p class="text-gray-400 font-bold">Belum ada notifikasi baru untuk Anda.</p>
 </div>
 @endforelse
 </div>

 @if($notifications->hasPages())
 @include('partials.pagination', ['paginator' => $notifications, 'label' => 'notifikasi'])
 @endif
 </div>
 </div>

 @include('partials.footer')
 </main>

 <script>
 const btn = document.getElementById('toggle-sidebar');
 const sidebar = document.getElementById('sidebar');
 const main = document.getElementById('main-content');
 btn.addEventListener('click', () => { 
 sidebar.classList.toggle('sidebar-hidden'); 
 main.classList.toggle('main-expanded'); 
 });
 </script>

<script>
(function() {
 const toggleBtn = document.getElementById("toggle-sidebar");
 const sidebar = document.getElementById("sidebar");
 const main = document.getElementById("main-content");
 if (toggleBtn && !toggleBtn.dataset.sellerSidebarBound) {
 toggleBtn.dataset.sellerSidebarBound = "1";
 toggleBtn.addEventListener("click", function(e) {
 e.stopImmediatePropagation();
 if (window.innerWidth < 768) {
 sidebar?.classList.toggle("sidebar-open");
 } else {
 sidebar?.classList.toggle("sidebar-hidden");
 main?.classList.toggle("main-expanded");
 }
 }, true);
 }
 main?.addEventListener("click", function(e) {
 if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar")) {
 sidebar.classList.remove("sidebar-open");
 }
 });
})();
</script>
</body>
</html>