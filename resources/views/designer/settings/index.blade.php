<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Studio Identity</title>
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
 
 .switch { position: relative; display: inline-block; width: 44px; height: 22px; }
 .switch input { opacity: 0; width: 0; height: 0; }
 .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #E5E7EB; transition: .4s; border-radius: 20px; }
 .slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
 input:checked + .slider { background-color: #B5733A; }
 input:checked + .slider:before { transform: translateX(22px); }

 .modal-overlay { transition: opacity 0.3s ease; }
 .modal-content { transition: transform 0.3s ease, opacity 0.3s ease; }
 .custom-scroll::-webkit-scrollbar { width: 4px; }
 </style>
</head>
<body class="text-gray-800 flex h-screen bg-[#F8F6F4]">

 <!-- 1. SIDEBAR -->
 @include('designer.partials.sidebar')

 <div id="main-content" class="flex-1 flex flex-col min-w-0 overflow-hidden ml-0 md:ml-64 sidebar-transition">
 @include('designer.partials.header', ['title' => 'Studio Settings'])

 <form action="{{ route('designer.settings.update') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col min-w-0 overflow-hidden">
 @csrf

 <main class="flex-1 overflow-y-auto p-6 sm:p-8 space-y-6 custom-scroll">
 <div class="max-w-7xl mx-auto space-y-6">

 <div>
 <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Studio Settings</div>
 <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Pengaturan Studio</h2>
 <p class="text-xs text-gray-500 mt-1">Kelola profil studio, status operasional, dan rekening pencairan Anda.</p>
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
 <a href="{{ route('designer.settings') }}" class="px-5 py-3 text-xs font-semibold border-b-2 border-primary text-primary -mb-px transition-all">Studio Info</a>
 <a href="{{ route('designer.settings.bank') }}" class="px-5 py-3 text-xs font-semibold text-gray-500 hover:text-primary border-b-2 border-transparent -mb-px transition-all">Bank &amp; Payout</a>
 </div>

 <!-- IDENTITAS VISUAL STUDIO -->
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
 <div>
 <h3 class="text-sm font-bold text-gray-900">Identitas Visual Studio</h3>
 <p class="text-xs text-gray-400 mt-0.5">Foto profil dan gambar sampul yang tampil di halaman desainer.</p>
 </div>

 <div class="flex flex-col md:flex-row gap-6 items-start">
 <div class="space-y-2 shrink-0">
 <label class="block text-xs font-semibold text-gray-700">Foto Studio / Profil</label>
 <div class="w-44 h-44 rounded-xl bg-gray-50 border-2 border-dashed border-primary/25 relative overflow-hidden group cursor-pointer">
 <img id="avatar-preview" src="{{ $designer->designer_image ? asset('storage/' . $designer->designer_image) : 'https://ui-avatars.com/api/?name='.urlencode($designer->studio_name ?? Auth::user()->full_name).'&background=B5733A&color=fff' }}" class="w-full h-full object-cover">
 <label class="absolute inset-0 bg-primary/80 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer text-white gap-1">
 <input type="file" name="designer_image" class="hidden" onchange="previewImage(this, 'avatar-preview')">
 <i class="fa-solid fa-camera text-base"></i>
 <span class="text-[11px] font-semibold">Ganti Foto</span>
 </label>
 </div>
 <p class="text-[11px] text-gray-400">Rasio 1:1 (disarankan 500×500px)</p>
 </div>

 <div class="space-y-2 flex-1 w-full">
 <label class="block text-xs font-semibold text-gray-700">Studio Cover</label>
 <div class="w-full h-44 bg-gray-100 rounded-xl overflow-hidden group relative border-2 border-dashed border-gray-200">
 <img id="banner-preview" src="{{ $designer->banner_image ? asset('storage/' . $designer->banner_image) : 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1200' }}" class="w-full h-full object-cover">
 <label class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer">
 <input type="file" name="banner_image" class="hidden" onchange="previewImage(this, 'banner-preview')">
 <span class="bg-white text-gray-800 text-xs font-semibold px-3.5 py-2 rounded-lg shadow-sm">Ganti Studio Cover</span>
 </label>
 </div>
 <p class="text-[11px] text-gray-400">Disarankan ukuran 1200×400px (JPG/PNG)</p>
 </div>
 </div>
 </div>

 <!-- GRID ROW: IDENTITY & STATUS/HOURS -->
 <div class="grid grid-cols-12 gap-6 items-start">
 <!-- LEFT COLUMN -->
 <div class="col-span-12 lg:col-span-7">
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div>
 <h3 class="text-sm font-bold text-gray-900">Studio Identity</h3>
 <p class="text-xs text-gray-400 mt-0.5">Informasi keahlian, latar belakang, dan tautan portofolio.</p>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
 <div class="space-y-1.5">
 <label for="studio_name" class="block text-xs font-semibold text-gray-700">Display Name <span class="text-red-500">*</span></label>
 <input id="studio_name" type="text" name="studio_name" value="{{ old('studio_name', $designer->studio_name) }}" class="w-full h-10 bg-white @error('studio_name') border-red-500 @else border-gray-200 @enderror border rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
 @error('studio_name') <p class="text-xs text-red-500 font-medium mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</p> @enderror
 </div>
 <div class="space-y-1.5">
 <label for="specialty" class="block text-xs font-semibold text-gray-700">Specialization</label>
 <input id="specialty" type="text" name="specialty" value="{{ old('specialty', $designer->specialty) }}" placeholder="Contoh: Living Room Design, Modern Minimalist" class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
 @error('specialty') <p class="text-xs text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
 </div>
 </div>

 <div class="space-y-1.5">
 <label for="bio" class="block text-xs font-semibold text-gray-700">Design Philosophy &amp; Bio</label>
 <textarea id="bio" name="bio" rows="3" class="w-full bg-white border border-gray-200 rounded-lg p-3.5 text-xs font-medium text-gray-700 leading-relaxed focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">{{ old('bio', $designer->bio) }}</textarea>
 @error('bio') <p class="text-xs text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div class="space-y-1.5">
 <label for="education" class="block text-xs font-semibold text-gray-700">Education History</label>
 <textarea id="education" name="education" rows="3" placeholder="Contoh: B.Arch from University of Indonesia" class="w-full bg-white border border-gray-200 rounded-lg p-3.5 text-xs font-medium text-gray-700 leading-relaxed focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">{{ old('education', $designer->education) }}</textarea>
 @error('education') <p class="text-xs text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
 </div>
 <div class="space-y-1.5">
 <label for="awards" class="block text-xs font-semibold text-gray-700">Awards &amp; Achievements</label>
 <textarea id="awards" name="awards" rows="3" placeholder="Contoh: Best Interior Designer 2023" class="w-full bg-white border border-gray-200 rounded-lg p-3.5 text-xs font-medium text-gray-700 leading-relaxed focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">{{ old('awards', $designer->awards) }}</textarea>
 @error('awards') <p class="text-xs text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
 </div>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div class="space-y-1.5">
 <label for="instagram_url" class="block text-xs font-semibold text-gray-700"><i class="fa-brands fa-instagram mr-1 text-gray-400"></i> Instagram URL</label>
 <input id="instagram_url" type="url" name="instagram_url" value="{{ old('instagram_url', $designer->instagram_url) }}" placeholder="https://instagram.com/yourprofile" class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
 @error('instagram_url') <p class="text-xs text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
 </div>
 <div class="space-y-1.5">
 <label for="linkedin_url" class="block text-xs font-semibold text-gray-700"><i class="fa-brands fa-linkedin mr-1 text-gray-400"></i> LinkedIn URL</label>
 <input id="linkedin_url" type="url" name="linkedin_url" value="{{ old('linkedin_url', $designer->linkedin_url) }}" placeholder="https://linkedin.com/in/yourprofile" class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
 @error('linkedin_url') <p class="text-xs text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
 </div>
 </div>
 </div>
 </div>

 <!-- RIGHT COLUMN -->
 <div class="col-span-12 lg:col-span-5 space-y-6">
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex justify-between items-center">
 <div>
 <h3 class="text-sm font-bold text-gray-900">Studio Status</h3>
 <p class="text-xs text-gray-400 mt-0.5">Atur ketersediaan menerima proyek baru.</p>
 </div>
 <label class="switch shrink-0">
 <input type="checkbox" name="is_open" {{ $designer->is_open ? 'checked' : '' }}>
 <span class="slider"></span>
 </label>
 </div>
 <div id="status-box" class="p-4 {{ $designer->is_open ? 'bg-green-50/70 border-green-200 text-green-700' : 'bg-red-50/70 border-red-200 text-red-700' }} rounded-xl border transition-colors">
 <p id="status-text" class="text-xs font-bold leading-none">
 Currently: {{ $designer->is_open ? 'Open for Projects' : 'Closed for Projects' }}
 </p>
 <p id="status-subtext" class="text-xs font-medium mt-1.5 opacity-90">
 {{ $designer->is_open ? 'Klien bisa langsung kirim permintaan konsultasi.' : 'Maaf, untuk saat ini kami tidak menerima proyek baru.' }}
 </p>
 </div>
 </div>

 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex justify-between items-center">
 <div>
 <h3 class="text-sm font-bold text-gray-900">Operating Hours</h3>
 <p class="text-xs text-gray-400 mt-0.5">Jam kerja operasional studio.</p>
 </div>
 <button type="button" onclick="if (typeof toggleTimeModal === 'function') toggleTimeModal()" class="text-xs font-semibold text-primary hover:underline">Change</button>
 </div>
 <div class="grid grid-cols-2 gap-3">
 <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
 <p class="text-[11px] font-semibold text-gray-400 mb-1">From</p>
 <p class="text-base font-bold text-gray-900">09:00 AM</p>
 </div>
 <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
 <p class="text-[11px] font-semibold text-gray-400 mb-1">Until</p>
 <p class="text-base font-bold text-gray-900">06:00 PM</p>
 </div>
 </div>
 </div>
 </div>
 </div>

 <!-- ACTION BAR -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm px-6 py-4 flex flex-wrap items-center justify-between gap-4">
 <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
 <i class="fa-solid fa-circle-info text-primary"></i>
 <span>Perubahan profil akan langsung tampil setelah disimpan.</span>
 </div>
 <div class="flex items-center gap-2.5 ml-auto">
 <button type="reset" class="h-10 px-4 border border-gray-200 text-gray-600 hover:border-primary hover:text-primary rounded-lg text-xs font-semibold transition-all">Batal</button>
 <button type="submit" class="h-10 px-5 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-opacity-90 transition-all">Simpan Profil</button>
 </div>
 </div>
 </div>
 </main>
 @include('partials.footer')

 </form>
 </div>

 <!-- MODALS (Placeholder/Optional logic) -->
 <!-- ... same modals as before ... -->

 <script>
 function toggleSidebar() { 
 document.getElementById('sidebar').classList.toggle('sidebar-closed'); 
 document.getElementById('main-content').classList.toggle('main-full'); 
 }

 function previewImage(input, previewId) {
 if (input.files && input.files[0]) {
 var reader = new FileReader();
 reader.onload = function(e) {
 document.getElementById(previewId).src = e.target.result;
 }
 reader.readAsDataURL(input.files[0]);
 }
 }

 // Real-time status update for UI
 document.querySelector('input[name="is_open"]').addEventListener('change', function() {
 const box = document.getElementById('status-box');
 const text = document.getElementById('status-text');
 const subtext = document.getElementById('status-subtext');
 
 if (this.checked) {
 box.classList.remove('bg-red-50/50', 'border-red-100', 'text-red-700');
 box.classList.add('bg-green-50/50', 'border-green-100', 'text-green-700');
 text.innerText = 'Currently: Open for Projects';
 subtext.innerText = 'Klien bisa langsung kirim permintaan konsultasi.';
 } else {
 box.classList.remove('bg-green-50/50', 'border-green-100', 'text-green-700');
 box.classList.add('bg-red-50/50', 'border-red-100', 'text-red-700');
 text.innerText = 'Currently: Closed for Projects';
 subtext.innerText = 'Maaf, untuk saat ini kami tidak menerima proyek baru.';
 }
 });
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