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
                    id="detail-menu-btn"
                    type="button"
                    aria-label="Buka Menu"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-200/70 text-[#1F2421] hover:bg-slate-300/70 transition">
                    <svg id="detail-icon-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="detail-icon-close" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Dropdown Menu Mobile -->
            <div id="detail-menu-drawer" class="hidden md:hidden absolute top-full left-4 right-4 mt-2 bg-white border border-slate-200 rounded-2xl p-4 shadow-xl flex-col gap-1 z-50">
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Home</a>
                <a href="{{ route('destinations') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-[#1F2421] text-sm font-semibold">Destinasi</a>
                <a href="{{ route('stories') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Cerita</a>
                <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Tentang</a>
                <a href="{{ route('map') }}" class="mt-2 px-4 py-2.5 rounded-full bg-[#9E5A3C] text-white text-center text-xs font-semibold">Peta Lokasi →</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
        <!-- Breadcrumb -->
        <div class="text-xs text-slate-500 mb-5 sm:mb-6 flex flex-wrap items-center gap-x-2 gap-y-1">
            <a href="{{ route('home') }}" class="hover:underline">Home</a> <span>/</span>
            <a href="{{ route('destinations') }}" class="hover:underline">Destinasi</a> <span>/</span>
            <span class="text-slate-800 font-medium truncate max-w-[200px] sm:max-w-none">{{ $destination->name }}</span>
        </div>

        <!-- Hero Foto Wisata -->
        <div class="gsap-detail relative h-[40vh] min-h-[280px] sm:h-[50vh] sm:min-h-[380px] rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden shadow-md bg-slate-200 mb-6 sm:mb-10">
            @if($destination->image)
                <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#2d3e35] to-[#1E2326] text-white/60">
                    Belum ada foto
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="absolute bottom-5 left-5 right-5 sm:bottom-8 sm:left-8 sm:right-8 text-white">
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-2.5 sm:mb-3">
                    <span class="px-2.5 sm:px-3 py-1 rounded-full bg-white/20 backdrop-blur text-[11px] sm:text-xs font-medium">
                        {{ $destination->region->name }}
                    </span>
                    <span class="px-2.5 sm:px-3 py-1 rounded-full bg-white/20 backdrop-blur text-[11px] sm:text-xs font-medium">
                        {{ $destination->category }}
                    </span>
                    @if($destination->is_unique)
                        <span class="px-2.5 sm:px-3 py-1 rounded-full bg-[#9E5A3C] text-[11px] sm:text-xs font-semibold">
                            Rekomendasi Unik
                        </span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-medium tracking-tight leading-tight">{{ $destination->name }}</h1>
            </div>
        </div>

        <!-- Konten & Peta Mini -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="gsap-detail bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-slate-200/70 shadow-sm">
                    <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4 text-[#1F2421]">Tentang Tempat Ini</h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $destination->description }}
                    </p>

                    <div class="mt-6 sm:mt-8 pt-5 sm:pt-6 border-t border-slate-100">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-slate-400 mb-1">Alamat Lengkap</p>
                        <p class="text-sm text-slate-700 font-medium leading-relaxed">{{ $destination->address }}</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar Peta Mini & Arah -->
            <aside class="gsap-detail space-y-4">
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/70 shadow-sm">
                    <h3 class="text-sm font-semibold mb-3">Lokasi di Peta</h3>
                    <div wire:ignore class="rounded-2xl overflow-hidden border border-slate-200 mb-4">
                        <div id="detail-map" class="w-full h-52 sm:h-56 z-0"></div>
                    </div>
                    <a
                        href="https://www.google.com/maps/search/?api=1&query={{ $destination->latitude }},{{ $destination->longitude }}"
                        target="_blank"
                        class="flex items-center justify-center w-full bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs sm:text-sm font-medium py-3 rounded-full transition">
                        Buka Rute Google Maps →
                    </a>
                </div>
            </aside>
        </div>

        <!-- Rekomendasi Lainnya -->
        @if($relatedDestinations->count() > 0)
            <section class="mt-12 sm:mt-16">
                <h2 class="text-xl sm:text-2xl font-medium mb-5 sm:mb-6">Wisata Lain di {{ $destination->region->name }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($relatedDestinations as $rel)
                        <a href="{{ route('destination.detail', $rel->slug) }}" class="group bg-white rounded-2xl sm:rounded-3xl overflow-hidden border border-slate-200/70 shadow-sm block">
                            <div class="h-44 bg-slate-200 overflow-hidden">
                                @if($rel->image)
                                    <img src="{{ asset('storage/' . $rel->image) }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                            </div>
                            <div class="p-4 sm:p-5">
                                <p class="text-[11px] uppercase tracking-wider text-slate-400">{{ $rel->category }}</p>
                                <h3 class="text-base font-semibold text-[#1F2421] mt-1">{{ $rel->name }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const btn = document.getElementById('detail-menu-btn');
            const drawer = document.getElementById('detail-menu-drawer');
            const iconOpen = document.getElementById('detail-icon-open');
            const iconClose = document.getElementById('detail-icon-close');

            if (btn && drawer) {
                btn.addEventListener('click', () => {
                    const isHidden = drawer.classList.contains('hidden');
                    drawer.classList.toggle('hidden', !isHidden);
                    drawer.classList.toggle('flex', isHidden);
                    iconOpen.classList.toggle('hidden', isHidden);
                    iconClose.classList.toggle('hidden', !isHidden);
                });
            }

            const lat = {{ (float) $destination->latitude }};
            const lng = {{ (float) $destination->longitude }};

            const map = L.map('detail-map').setView([lat, lng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);
            L.marker([lat, lng]).addTo(map).bindPopup('<b>{{ $destination->name }}</b>').openPopup();

            if (window.gsap) {
                gsap.from('.gsap-detail', {
                    y: 25, opacity: 0, duration: 0.7, stagger: 0.12, ease: 'power2.out', clearProps: 'all'
                });
            }
        });
    </script>
</div>