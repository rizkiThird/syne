<div class="min-h-[85vh] flex flex-col bg-[#F9F5F0]">
    <!-- Navbar + Mobile Menu -->
    <nav class="sticky top-0 z-40 bg-[#F9F5F0]/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between relative">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold tracking-[0.2em] uppercase text-sm text-[#1F2421] shrink-0" style="font-family: 'Syne', sans-serif;">
                <span class="text-lg">▲</span> SYNE
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-[#1F2421] transition">Home</a>
                <a href="{{ route('destinations') }}" class="hover:text-[#1F2421] transition">Destinasi</a>
                <a href="{{ route('stories') }}" class="hover:text-[#1F2421] transition">Cerita</a>
                <a href="{{ route('about') }}" class="hover:text-[#1F2421] transition">Tentang</a>
            </div>

            <!-- Filter Wilayah (Desktop/Tablet) -->
            <div class="hidden sm:flex items-center gap-2">
                <button
                    wire:click="filterRegion('all')"
                    class="px-4 py-1.5 rounded-full text-xs font-medium transition whitespace-nowrap {{ $selectedRegion === 'all' ? 'bg-[#3C463B] text-white' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-50' }}">
                    Semua
                </button>
                @foreach($regions as $r)
                    <button
                        wire:click="filterRegion({{ $r->id }})"
                        class="px-4 py-1.5 rounded-full text-xs font-medium transition whitespace-nowrap {{ (string)$selectedRegion === (string)$r->id ? 'bg-[#9E5A3C] text-white' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-50' }}">
                        {{ $r->name }}
                    </button>
                @endforeach
            </div>

            <!-- Tombol Hamburger Mobile -->
            <button
                id="map-menu-btn"
                type="button"
                aria-label="Buka Menu"
                class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-200/70 text-[#1F2421] hover:bg-slate-300/70 transition">
                <svg id="map-icon-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="map-icon-close" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Dropdown Menu Mobile -->
            <div id="map-menu-drawer" class="hidden md:hidden absolute top-full left-4 right-4 mt-2 bg-white border border-slate-200 rounded-2xl p-4 shadow-xl flex-col gap-1 z-50">
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Home</a>
                <a href="{{ route('destinations') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Destinasi</a>
                <a href="{{ route('stories') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Cerita</a>
                <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-sm font-medium transition">Tentang</a>
            </div>
        </div>

        <!-- Bar Filter Wilayah Khusus HP (Scrollable Horizontal) -->
        <div class="sm:hidden px-4 pb-3 flex items-center gap-2 overflow-x-auto">
            <button
                wire:click="filterRegion('all')"
                class="px-3.5 py-1.5 rounded-full text-xs font-medium transition whitespace-nowrap shrink-0 {{ $selectedRegion === 'all' ? 'bg-[#3C463B] text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                Semua
            </button>
            @foreach($regions as $r)
                <button
                    wire:click="filterRegion({{ $r->id }})"
                    class="px-3.5 py-1.5 rounded-full text-xs font-medium transition whitespace-nowrap shrink-0 {{ (string)$selectedRegion === (string)$r->id ? 'bg-[#9E5A3C] text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                    {{ $r->name }}
                </button>
            @endforeach
        </div>
    </nav>

    <!-- Area Peta -->
    <div wire:ignore class="flex-1 relative min-h-[70vh]">
        <div id="full-map" class="w-full h-full min-h-[70vh] z-0"></div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const btn = document.getElementById('map-menu-btn');
            const drawer = document.getElementById('map-menu-drawer');
            const iconOpen = document.getElementById('map-icon-open');
            const iconClose = document.getElementById('map-icon-close');

            if (btn && drawer) {
                btn.addEventListener('click', () => {
                    const isHidden = drawer.classList.contains('hidden');
                    drawer.classList.toggle('hidden', !isHidden);
                    drawer.classList.toggle('flex', isHidden);
                    iconOpen.classList.toggle('hidden', isHidden);
                    iconClose.classList.toggle('hidden', !isHidden);
                });
            }

            const map = L.map('full-map').setView([-7.22, 107.84], 9);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const markers = L.layerGroup().addTo(map);

            function renderMarkers(destinations) {
                markers.clearLayers();
                const bounds = [];

                destinations.forEach(d => {
                    L.marker([d.latitude, d.longitude])
                        .bindPopup(`
                            <div style="min-width:160px">
                                <small style="color:#64748b">${d.region?.name ?? ''} · ${d.category}</small><br>
                                <b>${d.name}</b><br>
                                <a href="/wisata/${d.slug}" style="color:#9E5A3C;font-weight:600;text-decoration:underline;font-size:12px;">Lihat Detail →</a>
                            </div>
                        `)
                        .addTo(markers);
                    bounds.push([d.latitude, d.longitude]);
                });

                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [40, 40], maxZoom: 13 });
                }
            }

            renderMarkers(@json($destinations->values()->toArray()));

            // Pastikan ukuran peta tetap rapi saat rotasi/resize layar
            setTimeout(() => map.invalidateSize(), 200);
            window.addEventListener('resize', () => map.invalidateSize());

            // Tampilkan posisi GPS pengguna jika diizinkan
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    L.circleMarker([pos.coords.latitude, pos.coords.longitude], {
                        radius: 8, color: '#2563eb', fillColor: '#3b82f6', fillOpacity: 0.9
                    }).bindPopup('Lokasimu saat ini').addTo(map);
                });
            }

            Livewire.on('map-filter-updated', (event) => {
                renderMarkers(event[0].destinations);
            });
        });
    </script>
</div>