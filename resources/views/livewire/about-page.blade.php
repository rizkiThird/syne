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
                <a href="{{ route('stories') }}" class="hover:text-[#1F2421] transition">Cerita</a>
                <a href="{{ route('about') }}" class="text-[#1F2421] border-b border-[#1F2421] pb-0.5">Tentang</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('map') }}" class="hidden sm:inline-flex bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-semibold px-5 py-2 rounded-full transition">
                    Peta Lokasi
                </a>

                <!-- Tombol Hamburger Mobile -->
                <button
                    id="about-menu-btn"
                    type="button"
                    aria-label="Buka Menu"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-200/70 text-[#1F2421] hover:bg-slate-300/70 transition">
                    <svg id="about-icon-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="about-icon-close" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Dropdown Menu Mobile -->
            <div id="about-menu-drawer" class="hidden md:hidden absolute top-full left-4 right-4 mt-2 bg-white border border-slate-200 rounded-2xl p-4 shadow-xl flex-col gap-1 z-50">
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Home</a>
                <a href="{{ route('destinations') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Destinasi</a>
                <a href="{{ route('stories') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Cerita</a>
                <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-[#1F2421] text-sm font-semibold">Tentang</a>
                <a href="{{ route('map') }}" class="mt-2 px-4 py-2.5 rounded-full bg-[#9E5A3C] text-white text-center text-xs font-semibold">Peta Lokasi →</a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-16">
        <div class="gsap-about bg-[#1E2326] text-white rounded-[1.5rem] sm:rounded-[2rem] p-6 sm:p-10 md:p-14 mb-8 sm:mb-10">
            <p class="text-[11px] sm:text-xs uppercase tracking-[0.2em] text-[#D89B7D] mb-3">Tentang SYNE</p>
            <h1 class="text-2xl sm:text-4xl md:text-5xl font-medium leading-tight mb-4 sm:mb-6">
                Panduan Pariwisata yang Beradaptasi dengan Lokasimu.
            </h1>
            <p class="text-white/80 leading-relaxed text-sm sm:text-base">
                SYNE menggunakan teknologi <strong>Geolocation API</strong> dan rumus jarak untuk mendeteksi wilayah tempatmu berada secara otomatis. Begitu kamu memasuki area seperti Ciwidey atau Tasikmalaya, tampilan, warna tema, fun fact, serta daftar rekomendasi tempat wisata akan langsung menyesuaikan secara <em>real-time</em>.
            </p>
        </div>

        <div class="gsap-about grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200/70 shadow-sm">
                <p class="text-2xl sm:text-3xl font-bold text-[#9E5A3C] mb-2">01</p>
                <h2 class="text-base sm:text-lg font-semibold mb-2">Deteksi Lokasi</h2>
                <p class="text-xs text-slate-500 leading-relaxed">Browser membaca koordinat GPS perangkat (dengan izinmu) untuk mengenali wilayah terdekat.</p>
            </div>
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200/70 shadow-sm">
                <p class="text-2xl sm:text-3xl font-bold text-[#9E5A3C] mb-2">02</p>
                <h2 class="text-base sm:text-lg font-semibold mb-2">Tampilan Dinamis</h2>
                <p class="text-xs text-slate-500 leading-relaxed">Warna tema, foto hero, dan fun fact berubah seketika menggunakan Laravel Livewire tanpa reload.</p>
            </div>
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200/70 shadow-sm">
                <p class="text-2xl sm:text-3xl font-bold text-[#9E5A3C] mb-2">03</p>
                <h2 class="text-base sm:text-lg font-semibold mb-2">Peta Interaktif</h2>
                <p class="text-xs text-slate-500 leading-relaxed">Seluruh titik wisata ditampilkan langsung di peta Leaflet.js lengkap dengan rute Google Maps.</p>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const btn = document.getElementById('about-menu-btn');
            const drawer = document.getElementById('about-menu-drawer');
            const iconOpen = document.getElementById('about-icon-open');
            const iconClose = document.getElementById('about-icon-close');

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
                gsap.from('.gsap-about', { y: 25, opacity: 0, duration: 0.7, stagger: 0.15, clearProps: 'all' });
            }
        });
    </script>
</div>