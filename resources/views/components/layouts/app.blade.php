<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cpolygon points='32,10 58,54 6,54' fill='%239E5A3C'/%3E%3C/svg%3E">
    <title>SYNE - Panduan Pariwisata Pintar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & GSAP dari Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet.js CSS & JS (CDN) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-[#F9F5F0] text-[#1F2421] antialiased flex flex-col min-h-screen">

    <!-- Konten Utama Halaman -->
    <div class="flex-1">
        {{ $slot }}
    </div>

    <!-- Footer Global (Otomatis Tampil di Semua Halaman) -->
    <footer class="relative bg-[#1E2326] text-white mt-20 overflow-hidden"  style="font-family: 'Syne', sans-serif;">
        <!-- Garis Aksen Atas -->
        <div class="h-1 w-full bg-gradient-to-r from-[#3C463B] via-[#9E5A3C] to-[#D89B7D]"></div>

        <div class="max-w-7xl mx-auto px-6 pt-16 pb-10">
            <!-- Bagian Atas: CTA & Brand -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 pb-14 border-b border-white/10">
                <!-- Kolom Brand -->
                <div class="lg:col-span-5 space-y-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-bold tracking-[0.2em] uppercase text-sm text-white">
                        <span class="text-[#D89B7D] text-lg">▲</span> SYNE
                    </a>
                    <p class="text-white/70 text-sm leading-relaxed max-w-sm">
                        Panduan pariwisata pintar berbasis lokasi. Tampilan, cerita unik, dan rekomendasi tempat wisata otomatis menyesuaikan di mana pun langkahmu berada.
                    </p>

                    <!-- Status Badge Wilayah -->
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-xs text-white/80">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Deteksi GPS aktif
                    </div>
                </div>

                <!-- Kolom Navigasi -->
                <div class="lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D89B7D]">Jelajahi</h4>
                    <ul class="space-y-2.5 text-sm text-white/70">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('destinations') }}" class="hover:text-white transition">Destinasi</a></li>
                        <li><a href="{{ route('stories') }}" class="hover:text-white transition">Cerita & Fun Fact</a></li>
                        <li><a href="{{ route('map') }}" class="hover:text-white transition">Peta Interaktif</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a></li>
                    </ul>
                </div>

                <!-- Kolom Wilayah Didukung -->
                <div class="lg:col-span-2 space-y-4">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D89B7D]">Wilayah</h4>
                    <ul class="space-y-2.5 text-sm text-white/70">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Ciwidey</a></li>
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Tasikmalaya</a></li>
                        <li class="text-white/40 text-xs pt-1">Segera hadir lainnya...</li>
                    </ul>
                </div>

                <!-- Kolom CTA -->
                <div class="lg:col-span-3 space-y-4">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D89B7D]">Mulai Petualangan</h4>
                    <p class="text-xs text-white/65 leading-relaxed">
                        Lihat seluruh titik wisata terbaik yang tersebar di sekitarmu lewat peta interaktif.
                    </p>
                    <a href="{{ route('map') }}" class="inline-flex items-center gap-2 bg-[#9E5A3C] hover:bg-[#874B30] text-white text-xs font-semibold px-5 py-3 rounded-full transition shadow-lg">
                        Buka Peta Lokasi →
                    </a>
                </div>
            </div>

            <!-- Teks Dekoratif Besar (Editorial Touch) -->
            <div class="py-6 border-b border-white/10 text-center overflow-hidden select-none">
                <p class="text-3xl sm:text-4xl md:text-6xl font-extrabold tracking-[0.12em] uppercase text-white/[0.04] leading-none">
                    SYNE
                </p>
            </div>

            <!-- Copyright Bawah -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/50">
                <p>&copy; {{ date('Y') }} SYNE</p>
                <a href="/admin" class="hover:text-white transition">Panel Admin →</a>
            </div>
        </div>
    </footer>

</body>
</html>