<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Kawa</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-gray-800">

<nav class="bg-black text-white">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold tracking-wide">PT KAWA</h1>
        <div class="space-x-6">
            <a href="/" class="hover:text-gray-300">Home</a>
            <a href="/about" class="hover:text-gray-300">About</a>
            <a href="/services" class="hover:text-gray-300">Services</a>
            <a href="/portfolio" class="hover:text-gray-300">Portfolio</a>
            <a href="/contact" class="hover:text-gray-300">Contact</a>
        </div>
    </div>
</nav>

<section class="bg-black text-white py-28">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-5xl font-bold mb-6 leading-tight">
            Membangun Masa Depan <br> Dengan Kualitas & Integritas
        </h2>
        <p class="text-lg text-gray-300 max-w-2xl mx-auto mb-8">
            PT Kawa adalah perusahaan konstruksi profesional yang berkomitmen menghadirkan
            hunian berkualitas tinggi dengan standar terbaik dan desain modern.
        </p>
        <div class="space-x-4">
            <a href="/portfolio" class="bg-white text-black px-6 py-3 font-semibold hover:bg-gray-200 transition">
                Lihat Proyek
            </a>
            <a href="/contact" class="border border-white px-6 py-3 font-semibold hover:bg-white hover:text-black transition">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10 text-center">
        <div>
            <h3 class="text-3xl font-bold mb-4">10+</h3>
            <p class="text-gray-600">Tahun Pengalaman</p>
        </div>
        <div>
            <h3 class="text-3xl font-bold mb-4">150+</h3>
            <p class="text-gray-600">Proyek Selesai</p>
        </div>
        <div>
            <h3 class="text-3xl font-bold mb-4">100%</h3>
            <p class="text-gray-600">Kepuasan Klien</p>
        </div>
    </div>
</section>

<section class="bg-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold mb-6">Kenapa Memilih PT Kawa?</h3>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 shadow-sm">
                <h4 class="font-semibold mb-3">Kualitas Terjamin</h4>
                <p class="text-gray-600">Menggunakan material terbaik dan tenaga profesional.</p>
            </div>
            <div class="bg-white p-8 shadow-sm">
                <h4 class="font-semibold mb-3">Desain Modern</h4>
                <p class="text-gray-600">Konsep arsitektur mengikuti tren dan kebutuhan klien.</p>
            </div>
            <div class="bg-white p-8 shadow-sm">
                <h4 class="font-semibold mb-3">Tepat Waktu</h4>
                <p class="text-gray-600">Komitmen menyelesaikan proyek sesuai jadwal.</p>
            </div>
        </div>
    </div>
</section>

<footer class="bg-black text-white py-6">
    <div class="max-w-7xl mx-auto px-6 text-center text-sm">
        © {{ date('Y') }} PT Kawa. All rights reserved.
    </div>
</footer>

</body>
</html>
