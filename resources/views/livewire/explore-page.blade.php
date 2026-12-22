<div class="min-h-screen bg-[#F9F5F0]">
    @if($activeRegion)
        <!-- HERO SECTION (Tinggi fleksibel + padding bawah lega agar tidak tertimpa kartu) -->
        <header class="relative w-full overflow-hidden pb-28 sm:pb-36 md:pb-44">
            <!-- Foto Background Dinamis Sesuai Wilayah -->
            @if($activeRegion->hero_image)
                <img
                    src="{{ asset('storage/' . $activeRegion->hero_image) }}"
                    alt="{{ $activeRegion->name }}"
                    class="gsap-hero-bg absolute inset-0 w-full h-full object-cover scale-105">
            @else
                <div class="absolute inset-0" style="background: linear-gradient(135deg, #2d3e35, {{ $activeRegion->theme_color }});"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/35 to-black/65"></div>

            <!-- Navbar Transparan + Mobile Menu -->
            <nav class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 py-5 sm:py-6 flex items-center justify-between text-white">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold tracking-[0.2em] uppercase text-sm shrink-0" style="font-family: 'Syne', sans-serif;">
                    <span class="text-lg">▲</span> SYNE
                </a>

                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-white/90">
                    <a href="{{ route('home') }}" class="text-white border-b border-white pb-0.5">Home</a>
                    <a href="{{ route('destinations') }}" class="hover:text-white transition">Destinasi</a>
                    <a href="{{ route('stories') }}" class="hover:text-white transition">Cerita</a>
                    <a href="{{ route('about') }}" class="hover:text-white transition">Tentang</a>
                </div>

                <!-- Switcher + Peta (Desktop/Tablet) + Hamburger (HP) -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <select
                        wire:change="selectRegion($event.target.value)"
                        class="bg-white/15 backdrop-blur border border-white/30 text-white text-[11px] sm:text-xs rounded-full px-2.5 sm:px-3 py-1.5 focus:outline-none max-w-[110px] sm:max-w-none truncate">
                        @foreach($regions as $r)
                            <option value="{{ $r->id }}" class="text-slate-900" {{ $r->id === $activeRegion->id ? 'selected' : '' }}>
                                {{ $r->name }}
                            </option>
                        @endforeach
                    </select>

                    <a href="{{ route('map') }}" class="hidden sm:inline-flex bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-semibold px-4 sm:px-5 py-2 rounded-full transition">
                        Peta Lokasi
                    </a>

                    <!-- Tombol Hamburger Mobile -->
                    <button
                        id="mobile-menu-btn"
                        type="button"
                        aria-label="Buka Menu"
                        class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/15 backdrop-blur border border-white/30 text-white hover:bg-white/25 transition">
                        <svg id="icon-menu-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="icon-menu-close" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Dropdown Menu Mobile -->
                <div id="mobile-menu-drawer" class="hidden md:hidden absolute top-full left-4 right-4 mt-2 bg-[#1E2326]/95 backdrop-blur-md border border-white/15 rounded-2xl p-4 shadow-2xl flex-col gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl bg-white/10 text-white text-sm font-medium">Home</a>
                    <a href="{{ route('destinations') }}" class="px-4 py-2.5 rounded-xl hover:bg-white/10 text-white/85 text-sm font-medium transition">Destinasi</a>
                    <a href="{{ route('stories') }}" class="px-4 py-2.5 rounded-xl hover:bg-white/10 text-white/85 text-sm font-medium transition">Cerita</a>
                    <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-xl hover:bg-white/10 text-white/85 text-sm font-medium transition">Tentang</a>
                    <a href="{{ route('map') }}" class="mt-2 px-4 py-2.5 rounded-full bg-[#9E5A3C] text-white text-center text-xs font-semibold">Peta Lokasi →</a>
                </div>
            </nav>

            <!-- Teks Utama Hero (Selalu aman di atas kartu) -->
            <div class="relative z-10 max-w-4xl mx-auto px-5 sm:px-6 pt-10 sm:pt-14 md:pt-20 text-center text-white">
                <p class="gsap-hero-text text-[11px] sm:text-xs uppercase tracking-[0.2em] sm:tracking-[0.25em] text-white/80 mb-3">
                    {{ $autoDetected ? 'Lokasi Terdeteksi Otomatis' : 'Menjelajahi Wilayah' }} · {{ $activeRegion->name }}
                </p>
                <h1 class="gsap-hero-text text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-medium tracking-tight leading-tight mb-4 sm:mb-5">
                    Jelajahi Pesona <br> {{ $activeRegion->name }}
                </h1>
                <p class="gsap-hero-text text-sm md:text-base text-white/90 max-w-xl mx-auto mb-7 sm:mb-8 font-light leading-relaxed">
                    {{ $activeRegion->description }}
                </p>

                <div class="gsap-hero-text flex flex-col sm:flex-row items-center justify-center gap-3.5 sm:gap-5">
                    <a href="{{ route('destinations') }}" class="w-full sm:w-auto bg-[#9E5A3C] hover:bg-[#874B30] text-white text-sm font-medium px-6 py-3 rounded-full transition shadow-lg">
                        Explore Wisata →
                    </a>
                    <a href="{{ route('stories') }}" class="text-white text-sm font-medium underline underline-offset-4 hover:text-white/80 transition py-1">
                        Lihat Fun Fact
                    </a>
                </div>
            </div>
        </header>

        <!-- KARTU POTRET INTERAKTIF (Maks 4 Terbaru, Grid 2x2 di HP, Kipas 3D di Tablet/Desktop) -->
        @php
            $featuredCards = $activeRegion->destinations->sortByDesc('created_at')->take(4)->values();
            $count = $featuredCards->count();
            $mid = ($count - 1) / 2;
        @endphp
        <section class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 -mt-16 sm:-mt-20 md:-mt-24">
            <div id="fan-cards-container" class="grid grid-cols-2 sm:flex sm:flex-wrap sm:justify-center sm:items-center gap-3 sm:gap-5 md:gap-6" style="perspective: 1200px;">
                @foreach($featuredCards as $idx => $dest)
                    @php
                        $offset = $idx - $mid;
                        $rotateDeg = $offset * 4;
                    @endphp
                    <a href="{{ route('destination.detail', $dest->slug) }}"
                       data-base-rotate="{{ $rotateDeg }}"
                       class="gsap-fan-card group relative block w-full sm:w-[170px] md:w-[205px] lg:w-[215px] aspect-[3/4] rounded-2xl overflow-hidden shadow-xl sm:shadow-2xl border-2 border-white/90 bg-slate-800 cursor-pointer will-change-transform">

                        @if($dest->image)
                            <img src="{{ asset('storage/' . $dest->image) }}" alt="{{ $dest->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-slate-600 via-slate-700 to-slate-900"></div>
                        @endif

                        <!-- Glare Cahaya saat hover -->
                        <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300" style="background: radial-gradient(circle at 50% 0%, rgba(255,255,255,0.35), transparent 65%);"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent"></div>

                        <!-- Konten Teks di Bawah Kartu -->
                        <div class="absolute bottom-0 left-0 right-0 p-3 sm:p-4 text-white">
                            <span class="inline-block text-[9px] sm:text-[10px] uppercase tracking-widest px-2 py-0.5 rounded-full bg-white/20 backdrop-blur mb-1 sm:mb-1.5">
                                {{ $dest->category }}
                            </span>
                            <h3 class="text-xs sm:text-sm font-semibold leading-snug line-clamp-2">
                                {{ $dest->name }}
                            </h3>
                            <span class="hidden sm:inline-flex items-center gap-1 text-[11px] text-[#E6B8A2] mt-1 opacity-0 translate-y-2 transition-all duration-300 group-hover:opacity-100 group-hover:translate-y-0">
                                Jelajahi →
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- FILTER BAR -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-4 sm:pb-6">
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <span class="text-xs sm:text-sm text-slate-500 mr-1 sm:mr-2">Filter:</span>
                @foreach(['Semua', 'Unik', 'Alam', 'Kuliner', 'Budaya'] as $cat)
                    <button
                        wire:click="setCategory('{{ $cat }}')"
                        class="px-4 sm:px-5 py-1.5 rounded-full text-xs font-medium border transition {{ $selectedCategory === $cat ? 'bg-[#3C463B] text-white border-[#3C463B]' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </section>

        <!-- FEATURED DESTINATIONS (Layout Horizontal Editorial) -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-medium tracking-tight text-[#1F2421]">
                    Rekomendasi di {{ $activeRegion->name }}
                </h2>
                <a href="{{ route('destinations') }}" class="w-fit text-xs font-medium border border-slate-300 px-4 py-2 rounded-full hover:bg-slate-900 hover:text-white transition">
                    Semua Wisata →
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">
                @foreach($destinations as $dest)
                    <article class="gsap-reveal bg-white rounded-3xl overflow-hidden border border-slate-200/70 shadow-sm grid grid-cols-1 sm:grid-cols-5 sm:h-64 group">
                        <div class="sm:col-span-3 h-52 sm:h-full overflow-hidden bg-slate-200">
                            @if($dest->image)
                                <img src="{{ asset('storage/' . $dest->image) }}" alt="{{ $dest->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                        </div>
                        <div class="sm:col-span-2 p-5 sm:p-6 flex flex-col justify-between">
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-slate-400 mb-1">{{ $dest->category }}</p>
                                <h3 class="text-lg sm:text-xl font-semibold text-[#1F2421] mb-2 sm:mb-3">{{ $dest->name }}</h3>
                                <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                    {{ $dest->description }}
                                </p>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('destination.detail', $dest->slug) }}" class="inline-flex items-center gap-2 bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-medium px-5 py-2.5 rounded-full transition">
                                    Lihat Wisata →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- DARK BANNER SECTION (Fun Fact & Pengalaman Lokal) -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
            <div class="gsap-reveal bg-[#1E2326] text-white rounded-[2rem] p-6 sm:p-10 md:p-14 grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-center overflow-hidden">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#D89B7D] mb-3">
                        Fun Fact {{ $activeRegion->name }}
                    </p>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-medium leading-tight mb-4 sm:mb-5">
                        Cerita Unik untuk Penjelajah Penasaran
                    </h2>
                    <p class="text-white/75 text-sm md:text-base leading-relaxed mb-6 sm:mb-8">
                        {{ $activeRegion->fun_fact }}
                    </p>
                    <a href="{{ route('stories') }}" class="inline-flex items-center gap-2 bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-medium px-6 py-3 rounded-full transition">
                        Baca Semua Cerita →
                    </a>
                </div>
                <div class="h-56 sm:h-72 md:h-80 rounded-2xl overflow-hidden bg-slate-800">
                    @if($activeRegion->hero_image)
                        <img src="{{ asset('storage/' . $activeRegion->hero_image) }}" alt="{{ $activeRegion->name }}" class="w-full h-full object-cover opacity-90">
                    @endif
                </div>
            </div>
        </section>

        <!-- Script GSAP Interaktif + Mobile Menu + Geolocation Pop-up -->
        <script>
            document.addEventListener('livewire:initialized', () => {
                // Toggle Menu Mobile
                const menuBtn = document.getElementById('mobile-menu-btn');
                const menuDrawer = document.getElementById('mobile-menu-drawer');
                const iconOpen = document.getElementById('icon-menu-open');
                const iconClose = document.getElementById('icon-menu-close');

                if (menuBtn && menuDrawer) {
                    menuBtn.addEventListener('click', () => {
                        const isHidden = menuDrawer.classList.contains('hidden');
                        menuDrawer.classList.toggle('hidden', !isHidden);
                        menuDrawer.classList.toggle('flex', isHidden);
                        iconOpen.classList.toggle('hidden', isHidden);
                        iconClose.classList.toggle('hidden', !isHidden);
                    });
                }

                function initAnimations() {
                    if (!window.gsap) return;

                    const isDesktop = window.innerWidth >= 640;

                    // 1. Efek masuk Hero
                    gsap.from('.gsap-hero-text', {
                        y: 30, opacity: 0, duration: 0.9, stagger: 0.15, ease: 'power3.out', clearProps: 'all'
                    });

                    // 2. Efek Kartu Kipas Mekar dari Tengah (Fan-Out)
                    const cards = gsap.utils.toArray('.gsap-fan-card');
                    cards.forEach((card, i) => {
                        const baseRotate = isDesktop ? parseFloat(card.dataset.baseRotate || 0) : 0;
                        gsap.fromTo(card,
                            {
                                y: 60,
                                opacity: 0,
                                scale: 0.9,
                                rotation: isDesktop ? baseRotate * 2.5 : 0,
                            },
                            {
                                y: 0,
                                opacity: 1,
                                scale: 1,
                                rotation: baseRotate,
                                duration: 0.85,
                                delay: 0.2 + (i * 0.08),
                                ease: 'back.out(1.4)',
                            }
                        );

                        // 3. Interaksi 3D Tilt + Spotlight hanya di layar Tablet/Desktop
                        if (isDesktop) {
                            const glare = card.querySelector('.card-glare');

                            card.addEventListener('mouseenter', () => {
                                cards.forEach(other => {
                                    if (other !== card) {
                                        gsap.to(other, { scale: 0.93, opacity: 0.65, duration: 0.3, ease: 'power2.out' });
                                    }
                                });
                                gsap.to(card, { scale: 1.08, y: -16, rotation: 0, zIndex: 40, duration: 0.35, ease: 'power2.out' });
                                if (glare) glare.style.opacity = '1';
                            });

                            card.addEventListener('mousemove', (e) => {
                                const rect = card.getBoundingClientRect();
                                const x = e.clientX - rect.left;
                                const y = e.clientY - rect.top;
                                const rotateY = ((x / rect.width) - 0.5) * 18;
                                const rotateX = ((y / rect.height) - 0.5) * -18;

                                gsap.to(card, {
                                    rotationX: rotateX,
                                    rotationY: rotateY,
                                    transformPerspective: 900,
                                    duration: 0.2,
                                    ease: 'power1.out'
                                });

                                if (glare) {
                                    glare.style.background = `radial-gradient(circle at ${x}px ${y}px, rgba(255,255,255,0.4), transparent 60%)`;
                                }
                            });

                            card.addEventListener('mouseleave', () => {
                                cards.forEach(other => {
                                    const rot = parseFloat(other.dataset.baseRotate || 0);
                                    gsap.to(other, {
                                        scale: 1,
                                        opacity: 1,
                                        y: 0,
                                        rotation: rot,
                                        rotationX: 0,
                                        rotationY: 0,
                                        zIndex: 1,
                                        duration: 0.45,
                                        ease: 'power2.out'
                                    });
                                });
                                if (glare) glare.style.opacity = '0';
                            });
                        }
                    });

                    // 4. Parallax Hero & Scroll Reveal
                    if (window.ScrollTrigger) {
                        gsap.to('.gsap-hero-bg', {
                            yPercent: 18,
                            ease: 'none',
                            scrollTrigger: { trigger: 'header', start: 'top top', end: 'bottom top', scrub: true }
                        });

                        gsap.utils.toArray('.gsap-reveal').forEach((el) => {
                            gsap.from(el, {
                                y: 40, opacity: 0, duration: 0.8, ease: 'power2.out',
                                scrollTrigger: { trigger: el, start: 'top 85%', once: true }
                            });
                        });
                    }
                }

                initAnimations();

                // --- LOGIKA POP-UP IZIN LOKASI ---
                const modal = document.getElementById('location-permission-modal');
                const btnAllow = document.getElementById('btn-allow-location');
                const btnSkip = document.getElementById('btn-skip-location');

                function requestUserLocation() {
                    if (!navigator.geolocation) return;
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            @this.call('detectRegion', pos.coords.latitude, pos.coords.longitude);
                        },
                        (err) => {
                            console.log('Izin lokasi ditolak atau gagal:', err.message);
                        }
                    );
                }

                const locationChoice = localStorage.getItem('SYNE_location_prompt');

                if (!locationChoice) {
                    setTimeout(() => {
                        if (modal) {
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');
                        }
                    }, 800);
                } else if (locationChoice === 'allowed') {
                    requestUserLocation();
                }

                if (btnAllow) {
                    btnAllow.addEventListener('click', () => {
                        localStorage.setItem('SYNE_location_prompt', 'allowed');
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                        requestUserLocation();
                    });
                }

                if (btnSkip) {
                    btnSkip.addEventListener('click', () => {
                        localStorage.setItem('SYNE_location_prompt', 'skipped');
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    });
                }
            });
        </script>
    @endif

    <!-- Modal Notifikasi Meminta Izin Lokasi -->
    <div id="location-permission-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-[#F9F5F0] text-[#1F2421] rounded-[2rem] max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200/80 text-center space-y-5">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-[#9E5A3C]/10 text-[#9E5A3C] flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11a3 3 0 100-6 3 3 0 000 6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
            </div>

            <div class="space-y-2">
                <h3 class="text-xl font-bold tracking-tight" style="font-family: 'Syne', sans-serif;">
                    Aktifkan Lokasi Otomatis?
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Izinkan SYNE mengakses lokasimu agar tampilan, cerita unik, dan rekomendasi wisata langsung menyesuaikan dengan wilayah tempatmu berada.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button
                    id="btn-allow-location"
                    type="button"
                    class="flex-1 bg-[#9E5A3C] hover:bg-[#874B30] text-white text-sm font-semibold py-3 px-5 rounded-full transition shadow-md cursor-pointer">
                    Izinkan Lokasi
                </button>
                <button
                    id="btn-skip-location"
                    type="button"
                    class="flex-1 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-sm font-medium py-3 px-5 rounded-full transition cursor-pointer">
                    Nanti Saja
                </button>
            </div>
        </div>
    </div>
</div>