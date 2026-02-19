<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Kawa</title>
    @vite('resources/css/app.css')
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-white text-gray-800">

<!-- NAVBAR -->
<nav class="fixed w-full bg-white/80 backdrop-blur-md shadow-sm z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold tracking-wide">PT KAWA</h1>
        <div class="space-x-8 hidden md:block">
            <a href="#about" class="hover:text-black text-gray-600">About</a>
            <a href="#services" class="hover:text-black text-gray-600">Services</a>
            <a href="#portfolio" class="hover:text-black text-gray-600">Portfolio</a>
            <a href="#contact" class="hover:text-black text-gray-600">Contact</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="h-screen bg-black text-white flex items-center">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
            Membangun Hunian <br> Berkualitas Tinggi
        </h2>
        <p class="text-gray-300 max-w-xl mb-8">
            PT Kawa adalah perusahaan konstruksi profesional yang menghadirkan
            rumah modern dengan standar kualitas dan integritas terbaik.
        </p>
        <a href="#portfolio" class="bg-white text-black px-6 py-3 font-semibold hover:bg-gray-200 transition">
            Lihat Proyek
        </a>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-24">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
        <div>
            <h3 class="text-3xl font-bold mb-6">Tentang PT Kawa</h3>
            <p class="text-gray-600 mb-4">
                Berdiri dengan visi menjadi perusahaan konstruksi terpercaya,
                PT Kawa telah menyelesaikan berbagai proyek hunian modern
                dengan standar profesional tinggi.
            </p>
            <p class="text-gray-600">
                Kami mengutamakan kualitas material, ketepatan waktu,
                dan kepuasan klien dalam setiap proyek yang kami kerjakan.
            </p>
        </div>
        <div class="bg-gray-200 h-80 rounded-lg"></div>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="bg-gray-100 py-24">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold mb-12">Layanan Kami</h3>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 shadow-sm rounded-lg">
                <h4 class="font-semibold mb-4">Pembangunan Rumah</h4>
                <p class="text-gray-600">Hunian modern dengan desain elegan dan material terbaik.</p>
            </div>
            <div class="bg-white p-8 shadow-sm rounded-lg">
                <h4 class="font-semibold mb-4">Renovasi</h4>
                <p class="text-gray-600">Perbaikan dan pengembangan bangunan sesuai kebutuhan klien.</p>
            </div>
            <div class="bg-white p-8 shadow-sm rounded-lg">
                <h4 class="font-semibold mb-4">Desain & Konsultasi</h4>
                <p class="text-gray-600">Perencanaan arsitektur profesional dengan konsep modern.</p>
            </div>
        </div>
    </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio" class="py-24">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold mb-12">Proyek Perusahaan</h3>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-gray-200 h-64 rounded-lg"></div>
            <div class="bg-gray-200 h-64 rounded-lg"></div>
            <div class="bg-gray-200 h-64 rounded-lg"></div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="bg-black text-white py-20">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 text-center gap-10">
        <div>
            <h4 class="text-4xl font-bold mb-2">10+</h4>
            <p class="text-gray-400">Tahun Pengalaman</p>
        </div>
        <div>
            <h4 class="text-4xl font-bold mb-2">150+</h4>
            <p class="text-gray-400">Proyek Selesai</p>
        </div>
        <div>
            <h4 class="text-4xl font-bold mb-2">100%</h4>
            <p class="text-gray-400">Kepuasan Klien</p>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-24">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold mb-8">Hubungi Kami</h3>
        <p class="text-gray-600 mb-6">
            Siap membangun proyek Anda? Hubungi kami sekarang.
        </p>
        <a href="#" class="bg-black text-white px-8 py-3 hover:bg-gray-800 transition">
            WhatsApp Kami
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-gray-100 py-6 text-center text-sm text-gray-600">
    © {{ date('Y') }} PT Kawa. All rights reserved.
</footer>

</body>
</html>
