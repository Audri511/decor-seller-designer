<header class="h-16 bg-primary flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-40 shadow-sm">
    <div class="flex items-center min-w-0">
        <button id="toggle-sidebar" type="button" onclick="if (typeof toggleSidebar === 'function') toggleSidebar()" class="text-white hover:opacity-80 mr-3 sm:mr-4 flex items-center justify-center transition-transform active:scale-95 shrink-0">
            <i class="fa-solid fa-bars-staggered text-xl"></i>
        </button>
        <h2 class="font-bold text-xs uppercase tracking-widest text-white leading-none truncate">{{ $title ?? 'Designer Portal' }}</h2>
    </div>

    <div class="flex items-center space-x-3 sm:space-x-6 text-white shrink-0">
        @isset($extra_action)
            {!! $extra_action !!}
        @endisset

        <a href="{{ route('notifications') }}" class="relative hover:opacity-80 transition-all">
            <i class="fa-solid fa-bell text-xl"></i>
            @php
                $headerDesigner = \App\Models\Designer::where('user_id', Auth::id())->first();
                $headerNotifCount = 0;
                if ($headerDesigner) {
                    $headerNotifCount = \App\Models\Consultation::where('designer_id', $headerDesigner->id)
                        ->whereIn('status', [0, 3, 5])
                        ->count();
                }
            @endphp
            @if($headerNotifCount > 0)
                <span class="absolute -top-1 -right-1 bg-white text-primary text-[8px] font-bold px-1 rounded-full border border-primary">
                    {{ $headerNotifCount }}
                </span>
            @endif
        </a>
        <p class="text-[10px] font-bold uppercase tracking-widest hidden md:block">{{ Auth::user()->full_name }}</p>
        <img src="{{ Auth::user()->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->full_name).'&background=fff&color=B5733A' }}" class="w-9 h-9 rounded-lg border-2 border-white/20 object-cover">
    </div>
</header>
