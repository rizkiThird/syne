<div class="min-h-screen bg-[#F9F5F0]">
    <!-- Navbar + Mobile Menu -->
    <nav class="sticky top-0 z-40 bg-[#F9F5F0]/90 backdrop-blur border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between relative">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold tracking-[0.2em] uppercase text-sm text-[#1F2421] shrink-0" style="font-family: 'Syne', sans-serif;">
                <span class="text-lg">▲</span> SYNE
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-[#1F2421] transition">Home</a>
                <a href="{{ route('destinations') }}" class="text-[#1F2421] border-b border-[#1F2421] pb-0.5">Destinasi</a>
                <a href="{{ route('stories') }}" class="hover:text-[#1F2421] transition">Cerita</a>
                <a href="{{ route('about') }}" class="hover:text-[#1F2421] transition">Tentang</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('map') }}" class="hidden sm:inline-flex bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-semibold px-5 py-2 rounded-full transition">
                    Peta Lokasi
                </a>

                <!-- Tombol Hamburger Mobile -->
                <button
                    id="dest-menu-btn"
                    type="button"
                    aria-label="Buka Menu"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-200/70 text-[#1F2421] hover:bg-slate-300/70 transition">
                    <svg id="dest-icon-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="dest-icon-close" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Dropdown Menu Mobile -->
            <div id="dest-menu-drawer" class="hidden md:hidden absolute top-full left-4 right-4 mt-2 bg-white border border-slate-200 rounded-2xl p-4 shadow-xl flex-col gap-1 z-50">
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Home</a>
                <a href="{{ route('destinations') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-[#1F2421] text-sm font-semibold">Destinasi</a>
                <a href="{{ route('stories') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Cerita</a>
                <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Tentang</a>
                <a href="{{ route('map') }}" class="mt-2 px-4 py-2.5 rounded-full bg-[#9E5A3C] text-white text-center text-xs font-semibold">Peta Lokasi →</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
        <!-- Header -->
        <div class="gsap-dest-header mb-6 sm:mb-10">
            <p class="text-[11px] sm:text-xs uppercase tracking-[0.2em] text-[#9E5A3C] font-semibold mb-2">
                Katalog Wisata · {{ $activeRegion?->name }}
            </p>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-medium tracking-tight text-[#1F2421] leading-tight">
                Semua Destinasi di {{ $activeRegion?->name }}
            </h1>
        </div>

        <!-- Bar Pencarian & Filter -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/70 shadow-sm mb-8 sm:mb-10 flex flex-col lg:flex-row gap-3 sm:gap-4 lg:items-center lg:justify-between">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari wisata di {{ $activeRegion?->name }}..."
                class="w-full lg:w-80 px-4 py-2.5 rounded-full border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#9E5A3C]">

            <div class="flex flex-wrap items-center gap-2">
                @foreach(['Semua', 'Unik', 'Alam', 'Kuliner', 'Budaya'] as $cat)
                    <button
                        wire:click="setCategory('{{ $cat }}')"
                        class="px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full text-xs font-medium transition {{ $selectedCategory === $cat ? 'bg-[#3C463B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grid Daftar Wisata -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @forelse($destinations as $dest)
                <article class="gsap-dest-card bg-white rounded-2xl sm:rounded-3xl overflow-hidden border border-slate-200/70 shadow-sm flex flex-col group">
                    <div class="h-48 sm:h-52 bg-slate-200 overflow-hidden relative">
                        @if($dest->image)
                            <img src="{{ asset('storage/' . $dest->image) }}" alt="{{ $dest->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                        <span class="absolute top-3 left-3 sm:top-4 sm:left-4 px-2.5 sm:px-3 py-1 rounded-full bg-white/90 backdrop-blur text-[10px] sm:text-[11px] font-semibold text-slate-800">
                            {{ $dest->region->name }}
                        </span>
                    </div>

                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 mb-1">
                                {{ $dest->category }} {{ $dest->is_unique ? '· Unik' : '' }}
                            </p>
                            <h2 class="text-lg sm:text-xl font-semibold text-[#1F2421] mb-2">{{ $dest->name }}</h2>
                            <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                {{ $dest->description }}
                            </p>
                        </div>

                        <div class="mt-5 sm:mt-6">
                            <a href="{{ route('destination.detail', $dest->slug) }}" class="inline-flex items-center gap-2 bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-medium px-5 py-2.5 rounded-full transition">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-12 sm:py-16 text-center text-sm text-slate-500">
                    Tidak ada tempat wisata yang cocok dengan pencarianmu.
                </div>
            @endforelse
        </div>
    </main>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const btn = document.getElementById('dest-menu-btn');
            const drawer = document.getElementById('dest-menu-drawer');
            const iconOpen = document.getElementById('dest-icon-open');
            const iconClose = document.getElementById('dest-icon-close');

            if (btn && drawer) {
                btn.addEventListener('click', () => {
                    const isHidden = drawer.classList.contains('hidden');
                    drawer.classList.toggle('hidden', !isHidden);
                    drawer.classList.toggle('flex', isHidden);
                    iconOpen.classList.toggle('hidden', isHidden);
                    iconClose.classList.toggle('hidden', !isHidden);
                });
            }

            if (window.gsap) {
                gsap.from('.gsap-dest-header', { y: 20, opacity: 0, duration: 0.7, clearProps: 'all' });
                gsap.from('.gsap-dest-card', { y: 25, opacity: 0, duration: 0.6, stagger: 0.08, clearProps: 'all' });
            }
        });
    </script>
</div>