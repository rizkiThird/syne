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
                <a href="{{ route('destinations') }}" class="hover:text-[#1F2421] transition">Destinasi</a>
                <a href="{{ route('stories') }}" class="text-[#1F2421] border-b border-[#1F2421] pb-0.5">Cerita</a>
                <a href="{{ route('about') }}" class="hover:text-[#1F2421] transition">Tentang</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('map') }}" class="hidden sm:inline-flex bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-semibold px-5 py-2 rounded-full transition">
                    Peta Lokasi
                </a>

                <!-- Tombol Hamburger Mobile -->
                <button
                    id="story-menu-btn"
                    type="button"
                    aria-label="Buka Menu"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-200/70 text-[#1F2421] hover:bg-slate-300/70 transition">
                    <svg id="story-icon-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="story-icon-close" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Dropdown Menu Mobile -->
            <div id="story-menu-drawer" class="hidden md:hidden absolute top-full left-4 right-4 mt-2 bg-white border border-slate-200 rounded-2xl p-4 shadow-xl flex-col gap-1 z-50">
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Home</a>
                <a href="{{ route('destinations') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Destinasi</a>
                <a href="{{ route('stories') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-[#1F2421] text-sm font-semibold">Cerita</a>
                <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Tentang</a>
                <a href="{{ route('map') }}" class="mt-2 px-4 py-2.5 rounded-full bg-[#9E5A3C] text-white text-center text-xs font-semibold">Peta Lokasi →</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-8 sm:space-y-12">
        @if($activeRegion)
            <div>
                <p class="text-[11px] sm:text-xs uppercase tracking-[0.2em] text-[#9E5A3C] font-semibold mb-2">
                    Cerita & Fakta Unik · {{ $activeRegion->name }}
                </p>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-medium tracking-tight text-[#1F2421] leading-tight">
                    Di Balik Pesona {{ $activeRegion->name }}
                </h1>
            </div>

            <article class="gsap-story bg-white rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden border border-slate-200/70 shadow-sm grid grid-cols-1 lg:grid-cols-5">
                <div class="lg:col-span-2 h-56 sm:h-72 lg:h-auto bg-slate-200 overflow-hidden">
                    @if($activeRegion->hero_image)
                        <img src="{{ asset('storage/' . $activeRegion->hero_image) }}" alt="{{ $activeRegion->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-white font-semibold" style="background-color: {{ $activeRegion->theme_color }};">
                            {{ $activeRegion->name }}
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-3 p-6 sm:p-8 md:p-10 flex flex-col justify-center">
                    <span class="inline-block w-fit px-3 py-1 rounded-full text-[11px] sm:text-xs font-semibold text-white mb-4" style="background-color: {{ $activeRegion->theme_color }};">
                        Fun Fact · {{ $activeRegion->name }}
                    </span>
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-medium text-[#1F2421] mb-3 sm:mb-4 leading-snug">
                        Mengenal Lebih Dekat {{ $activeRegion->name }}
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4 sm:mb-6">
                        {{ $activeRegion->fun_fact }}
                    </p>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed mb-6">
                        {{ $activeRegion->description }}
                    </p>
                    <div>
                        <a href="{{ route('destinations') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#9E5A3C] hover:underline">
                            Jelajahi {{ $activeRegion->destinations->count() }} tempat wisata di {{ $activeRegion->name }} →
                        </a>
                    </div>
                </div>
            </article>
        @endif
    </main>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const btn = document.getElementById('story-menu-btn');
            const drawer = document.getElementById('story-menu-drawer');
            const iconOpen = document.getElementById('story-icon-open');
            const iconClose = document.getElementById('story-icon-close');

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
                gsap.from('.gsap-story', { y: 30, opacity: 0, duration: 0.7, stagger: 0.15, clearProps: 'all' });
            }
        });
    </script>
</div>