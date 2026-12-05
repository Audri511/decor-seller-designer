<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Notifikasi</title>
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
 @media (max-width: 1279px) {
 #sidebar { transform: translateX(-100%); }
 #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3); }
 #main-content { margin-left: 0 !important; }
 }
 @media (min-width: 1280px) {
 #sidebar.sidebar-hidden, #sidebar.sidebar-closed { transform: translateX(-100%); }
 #main-content.main-expanded, #main-content.main-full { margin-left: 0 !important; }
 }
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('designer.partials.sidebar')
 <div id="sidebar-backdrop" class="fixed inset-0 bg-black/40 z-40 hidden xl:hidden transition-opacity"></div>

 <main id="main-content" class="flex-1 flex flex-col ml-0 xl:ml-64 min-h-screen">
 @include('designer.partials.header', ['title' => 'Notifikasi'])
 <div class="p-6 sm:p-8 max-w-4xl w-full space-y-6">
 <div>
 <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Notifikasi Studio</p>
 <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Pusat Notifikasi</h2>
 <p class="text-sm text-gray-500 mt-1">Pembaruan konsultasi, proyek produksi, dan verifikasi portofolio.</p>
 </div>

 <div class="space-y-4">
 @forelse($notifications as $notification)
 @php
 $rawIcon = $notification->data['icon'] ?? 'bell';
 $iconClass = str_starts_with($rawIcon, 'fa-') ? $rawIcon : 'fa-' . $rawIcon;
 @endphp
 <div class="bg-white p-6 rounded-2xl border {{ $notification->read_at ? 'border-gray-200/80 shadow-sm' : 'border-primary/25 shadow-md shadow-primary/5' }} transition-all">
 <div class="flex items-start gap-5">
 <div class="w-11 h-11 rounded-xl {{ ($notification->data['type'] ?? '') == 'warning' ? 'bg-red-50 text-red-600' : 'bg-[#FAF1E8] text-primary' }} flex items-center justify-center flex-shrink-0">
 <i class="fa-solid {{ $iconClass }} text-lg"></i>
 </div>
 <div class="flex-1">
 <div class="flex justify-between items-start gap-4">
 <h3 class="text-base font-bold text-gray-900 tracking-tight">{{ $notification->data['title'] ?? 'Pemberitahuan' }}</h3>
 <span class="text-[11px] text-gray-400 font-semibold whitespace-nowrap">{{ $notification->created_at->locale('id')->diffForHumans() }}</span>
 </div>
 <p class="text-sm text-gray-600 mt-1.5 leading-relaxed">{{ $notification->data['message'] ?? '' }}</p>
 </div>
 </div>
 </div>
 @empty
 <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-gray-200">
 <p class="text-gray-400 font-semibold text-sm">Belum ada notifikasi.</p>
 </div>
 @endforelse

 @if($notifications->hasPages())
 <div class="mt-8">
 @include('partials.pagination', ['paginator' => $notifications, 'label' => 'notifikasi', 'standalone' => true])
 </div>
 @endif
 </div>
 </div>
 </main>


<script>
(function() {
 const sidebar = document.getElementById("sidebar");
 const main = document.getElementById("main-content");
 const backdrop = document.getElementById("sidebar-backdrop");
 const closeBtn = document.querySelector(".close-sidebar-btn");

 function closeMobileSidebar() {
 sidebar?.classList.remove("sidebar-open");
 backdrop?.classList.add("hidden");
 }

 window.toggleSidebar = function() {
 if (!sidebar) return;
 if (window.innerWidth < 1280) {
 sidebar.classList.toggle("sidebar-open");
 backdrop?.classList.toggle("hidden");
 } else {
 sidebar.classList.toggle("sidebar-hidden");
 main?.classList.toggle("main-expanded");
 }
 };

 const toggleBtn = document.getElementById("toggle-sidebar");
 if (toggleBtn && !toggleBtn.dataset.responsiveBound) {
 toggleBtn.dataset.responsiveBound = "1";
 toggleBtn.addEventListener("click", function(e) {
 e.stopImmediatePropagation();
 window.toggleSidebar();
 }, true);
 }

 closeBtn?.addEventListener("click", closeMobileSidebar);
 backdrop?.addEventListener("click", closeMobileSidebar);
})();
</script>
</body>
</html>