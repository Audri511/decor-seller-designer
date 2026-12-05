<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Bank & Payout</title>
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
 .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
 @media (max-width: 767px) {
 #sidebar { transform: translateX(-100%); }
 #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
 #main-content { margin-left: 0 !important; }
 }
 @media (min-width: 768px) {
 #sidebar.sidebar-hidden, #sidebar.sidebar-closed { transform: translateX(-100%); }
 #main-content.main-expanded, #main-content.main-full { margin-left: 0 !important; }
 }
 
 .tab-active { color: #B5733A; border-bottom: 3px solid #B5733A; }
 
 ::-webkit-scrollbar { width: 5px; }
 ::-webkit-scrollbar-thumb { background: #B5733A; border-radius: 10px; }
 
 .modal-overlay { transition: opacity 0.3s ease; }
 .modal-content { transition: transform 0.3s ease, opacity 0.3s ease; }
 </style>
</head>
<body class="text-gray-800 flex h-screen bg-[#F8F6F4]">

 @include('designer.partials.sidebar')

 <div id="main-content" class="flex-1 flex flex-col min-w-0 overflow-hidden ml-0 md:ml-64 sidebar-transition">
 @include('designer.partials.header', ['title' => 'Studio Settings'])

 <form action="{{ route('designer.settings.bank.update') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col min-w-0 overflow-hidden">
 @csrf

 <main class="flex-1 overflow-y-auto p-6 sm:p-8 space-y-6 custom-scroll">
 <div class="max-w-7xl mx-auto space-y-6">
 <div>
 <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Studio Settings</div>
 <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Bank &amp; Payout</h2>
 <p class="text-xs text-gray-500 mt-1">Atur rekening bank pencairan dana dan tanda tangan digital untuk invoice resmi.</p>
 </div>

 @if(session('success'))
 <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-3.5 rounded-xl text-xs font-semibold flex items-center gap-2.5">
 <i class="fa-solid fa-circle-check text-green-600"></i>
 <span>{{ session('success') }}</span>
 </div>
 @endif

 @if($errors->any())
 <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-xl text-xs font-semibold space-y-1">
 @foreach($errors->all() as $error)
 <p><i class="fa-solid fa-circle-exclamation mr-1.5"></i>{{ $error }}</p>
 @endforeach
 </div>
 @endif

 <!-- TAB NAVIGATION -->
 <div class="flex items-center gap-2 border-b border-gray-200">
 <a href="{{ route('designer.settings') }}" class="px-5 py-3 text-xs font-semibold text-gray-500 hover:text-primary border-b-2 border-transparent -mb-px transition-all">Studio Info</a>
 <a href="{{ route('designer.settings.bank') }}" class="px-5 py-3 text-xs font-semibold border-b-2 border-primary text-primary -mb-px transition-all">Bank &amp; Payout</a>
 </div>

 <!-- BANK ACCOUNT SECTION -->
 <section class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
 <div>
 <h3 class="text-sm font-bold text-gray-900">Primary Bank Account</h3>
 <p class="text-xs text-gray-400 mt-0.5">Rekening tujuan pencairan dana proyek konsultasi Anda.</p>
 </div>
 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div class="space-y-1.5">
 <label for="bank_name" class="block text-xs font-semibold text-gray-700">Nama Bank</label>
 <input id="bank_name" type="text" name="bank_name" value="{{ old('bank_name', $designer->bank_name) }}" placeholder="Contoh: BCA, Mandiri, BNI" class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
 </div>
 <div class="space-y-1.5">
 <label for="account_number" class="block text-xs font-semibold text-gray-700">Nomor Rekening</label>
 <input id="account_number" type="text" name="account_number" value="{{ old('account_number', $designer->account_number) }}" placeholder="Contoh: 8820xxxxxx" class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
 </div>
 </div>
 </section>

 <!-- SIGNATURE SECTION -->
 <section class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div>
 <h3 class="text-sm font-bold text-gray-900">Digital Signature</h3>
 <p class="text-xs text-gray-400 mt-0.5">Digunakan untuk tanda tangan resmi pada invoice dan dokumen proyek.</p>
 </div>
 
 <label class="h-44 border-2 border-dashed border-gray-200 rounded-xl flex flex-col items-center justify-center gap-3 hover:border-primary transition-all cursor-pointer group bg-gray-50/50 relative overflow-hidden">
 <input type="file" name="digital_signature" class="hidden" accept="image/*" onchange="previewImage(this, 'signature-preview')">
 
 <img id="signature-preview" src="{{ $designer->digital_signature ? asset('storage/' . $designer->digital_signature) : '' }}" class="h-full w-auto object-contain {{ $designer->digital_signature ? '' : 'hidden' }}">
 
 <div id="signature-placeholder" class="flex flex-col items-center justify-center gap-2.5 {{ $designer->digital_signature ? 'hidden' : '' }}">
 <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-300 group-hover:text-primary shadow-sm transition-all">
 <i class="fa-solid fa-signature text-xl"></i>
 </div>
 <div class="text-center">
 <p class="text-xs font-semibold text-gray-600">Klik untuk unggah tanda tangan studio</p>
 <p class="text-[11px] text-gray-400 mt-0.5">PNG atau JPG, maksimal 2MB</p>
 </div>
 </div>
 </label>
 </section>

 <!-- ACTION BAR -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm px-6 py-4 flex flex-wrap items-center justify-between gap-4">
 <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
 <i class="fa-solid fa-circle-info text-primary"></i>
 <span>Pastikan data rekening sudah benar sebelum menyimpan.</span>
 </div>
 <div class="flex items-center gap-2.5 ml-auto">
 <button type="reset" class="h-10 px-4 border border-gray-200 text-gray-600 hover:border-primary hover:text-primary rounded-lg text-xs font-semibold transition-all">Batal</button>
 <button type="submit" class="h-10 px-5 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-opacity-90 transition-all">Simpan Perubahan</button>
 </div>
 </div>
 </div>
 </main>
 @include('partials.footer')

 </form>
 </div>

 <script>
 function toggleSidebar() { document.getElementById('sidebar').classList.toggle('sidebar-closed'); document.getElementById('main-content').classList.toggle('main-full'); }
 
 function previewImage(input, previewId) {
 if (input.files && input.files[0]) {
 var reader = new FileReader();
 reader.onload = function(e) {
 var preview = document.getElementById(previewId);
 preview.src = e.target.result;
 preview.classList.remove('hidden');
 
 var placeholder = document.getElementById('signature-placeholder');
 if (placeholder) {
 placeholder.classList.add('hidden');
 }
 }
 reader.readAsDataURL(input.files[0]);
 }
 }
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