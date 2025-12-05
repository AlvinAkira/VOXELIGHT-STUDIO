<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VOXELIGHT STUDIO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'custom-darkblue': '#172F67', // Warna biru gelap
                    }
                }
            }
        }
    </script>
</head>
@extends('layouts.app')
@section('content')

    <body class="bg-white text-gray-900">

        <div class="h-22"></div>

        <section class="w-full bg-white relative overflow-hidden py-20">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 px-6 items-center">

                <div id="hero-image" class="p-4 bg-gray-50 rounded-2xl shadow-xl opacity-0">
                    <img src="images/logo.png" alt="" class="w-full h-auto rounded-xl object-cover" />
                </div>

                <div class="space-y-6">

                    <p id="intro-text" class="text-xl font-medium text-blue-600 opacity-0 transform translate-y-8">Layanan
                        Digital Terbaik</p>

                    <h1 id="heading"
                        class="text-5xl md:text-6xl font-extrabold leading-tight text-gray-900 opacity-0 transform translate-y-8">
                        <span class="text-yellow-400">VOXE</span><span class="text-blue-700">LIGHT</span> STUDIO
                    </h1>

                    <p id="paragraph"
                        class="text-3xl font-light leading-snug text-gray-700 border-l-4 border-blue-500 pl-4 opacity-0 transform translate-y-8">
                        Kami hadir untuk meningkatkan visibilitas bisnis Anda dengan <span
                            class="font-extrabold text-yellow-500">Jasa Pembuatan Website</span> dan <span
                            class="font-extrabold text-blue-600">SEO Bergaransi</span> yang terdepan.
                    </p>

                    <div class="pt-4">
                        <button id="cta-button"
                            class="bg-blue-600 text-white text-lg font-semibold py-3 px-8 rounded-lg shadow-md hover:bg-blue-700 transition duration-300 opacity-0 transform translate-y-8">
                            Konsultasi Gratis →
                        </button>
                    </div>
                </div>

            </div>
        </section>

        <section class="w-full bg-[#F4F7FC] py-20">
            <div id="stats-section" class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 px-6">

                <div class="space-y-12">

                    <div id="stat-1">
                        <div class="flex items-center space-x-4">
                            <img src="images/client.png" class="w-14 h-14" />
                            <div>
                                <h3 class="text-3xl font-bold"><span class="stat-number" data-target="1000">0</span>+</h3>
                                <p class="text-blue-600 font-semibold">Klien Kami</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">Dalam 6 Bulan Pertama</p>
                        <hr class="border-gray-300 mt-5">
                    </div>

                    <div id="stat-2">
                        <div class="flex items-center space-x-4">
                            <img src="images/thumbsup.png" class="w-14 h-14" />
                            <div>
                                <h3 class="text-3xl font-bold"><span class="stat-number" data-target="100">0</span>%</h3>
                                <p class="text-blue-600 font-semibold">Satisfaction</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">Fokus pada hasil nyata yang meningkatkan penjualan.</p>
                        <hr class="border-gray-300 mt-5">
                    </div>

                    <div id="stat-3">
                        <div class="flex items-center space-x-4">
                            <img src="images/uptodate.png" class="w-14 h-14" />
                            <div>
                                <h3 class="text-3xl font-bold">Modern</h3>
                                <p class="text-blue-600 font-semibold">Desain</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">Selalu up-to-date dengan tren digital terbaru.</p>
                        <hr class="border-gray-300 mt-5">
                    </div>

                </div>

                <div class="flex flex-col items-center">
                    <img id="center-image" src="images/homed.webp" class="rounded-lg shadow-md mb-6" />
                    <p id="center-text" class="text-gray-700 leading-relaxed text-md">
                        VOXELIGHT STUDIO bergerak di bidang jasa pembuatan website, yang berfokus pada memberikan
                        solusi digital modern untuk kebutuhan bisnis. Berdiri sejak 6 bulan yang lalu, Voxelight Studio
                        telah
                        melayani lebih dari 1.000 pelanggan di seluruh Indonesia.
                    </p>
                </div>

                <div>
                    <img id="side-image" src="images/homer.webp" class="rounded-xl shadow-lg w-full" />
                </div>

            </div>
        </section>

        <section class="bg-custom-darkblue text-white py-20 relative overflow-hidden"
            style="background: linear-gradient(357deg,rgba(48, 45, 207, 1) 0%, rgba(12, 12, 128, 1) 0%, rgba(59, 59, 247, 1) 100%);">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                    <div id="image-container" class="order-2 lg:order-1 flex justify-center lg:justify-start opacity-0">
                        <img id="image-mockup" src="images/homel.png"
                            alt="Web Development Illustration" class="w-full max-w-lg h-auto" />
                    </div>

                    <div class="order-1 lg:order-2 text-center lg:text-left space-y-4 pt-10 lg:pt-0">
                        <h2 id="title-text" class="text-4xl md:text-5xl font-extrabold leading-tight opacity-0">
                            <span style="color:#FFD400; font-weight:700;">VOXE</span><span style="color:#11111; font-weight:700;">LIGHT</span>
                            <span style="color:#000; font-weight:700;">STUDIO</span>
                        </h2>
                        <p id="desc-text" class="text-lg font-light leading-relaxed opacity-0">
                            "Jasa pembuatan website profesional yang melayani area Jakarta, Surabaya, Sidoarjo,
                            Bandung, Malang, Depok, Bekasi, Tangerang, Bali, Medan, Palembang, dan kota-kota besar
                            lainnya di seluruh Indonesia. Hadir dengan desain modern, fitur lengkap, dan harga
                            terjangkau untuk kebutuhan bisnis Anda!"
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <section class="bg-gray-50 py-20">
            <div class="max-w-7xl mx-auto px-6">
                <div id="profil-content" class="grid grid-cols-1 lg:grid-cols-2 gap-16">

                    <div id="profil-data">
                        <h4 class="text-sm font-semibold text-blue-600 mb-2">Profil Perusahaan</h4>
                        <h3 class="text-4xl font-light mb-8">VOXELIGHT STUDIO</h3>

                        <div class="space-y-4">
                            <div class="profil-item">
                                <p class="text-gray-900 font-medium">Nama Perusahaan: VOXELIGHT</p>
                                <hr class="border-gray-300 mt-2">
                            </div>

                            <div class="profil-item">
                                <p class="text-gray-900 font-medium">Bidang Usaha: Jasa Pembuatan Website</p>
                                <hr class="border-gray-300 mt-2">
                            </div>

                            <div class="profil-item">
                                <p class="text-gray-900 font-medium">Berdiri Sejak: Juni 2024</p>
                                <hr class="border-gray-300 mt-2">
                            </div>

                            <div class="profil-item">
                                <p class="text-gray-900 font-medium">Jumlah Pelanggan: 1.000 Pelanggan Dalam 6 Bulan Pertama
                                </p>
                                <hr class="border-gray-300 mt-2">
                            </div>
                        </div>
                    </div>

                    <div id="profil-text">
                        <h3 class="text-4xl font-normal mb-6">Tentang VOXELIGHT STUDIO</h3>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            VOXELIGHT STUDIO adalah sebuah software house berskala UMKM...
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Dengan mengutamakan kualitas, detail, serta tampilan yang clean...
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <section id="keunggulan" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 id="keunggulan-title" class="text-4xl md:text-5xl font-extrabold">Keunggulan Kami</h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <div class="p-6 h-full rounded-xl shadow-xl border-0 text-white keunggulan-card"
                        style="background: linear-gradient(135deg, #3753e1, #1e3bb3);">
                        <div class="flex items-start">
                            <i class="bi bi-lightning-charge-fill text-3xl p-3 rounded-full mr-4"
                                style="background-color: rgba(255, 255, 255, 0.1);"></i>
                            <div>
                                <h3 class="text-xl font-bold">Cepat & Profesional</h3>
                                <p class="mt-2 text-sm">Pengembangan website sesuai kebutuhan dalam waktu yang efisien.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200 keunggulan-card">
                        <div class="flex items-start">
                            <i class="bi bi-tags-fill text-3xl p-3 rounded-full mr-4 text-gray-700"
                                style="background-color: #e9ecef;"></i>
                            <div>
                                <h3 class="text-xl font-bold">Harga Transparan</h3>
                                <p class="mt-2 text-sm text-gray-700">Solusi terbaik dengan harga yang kompetitif.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200 keunggulan-card">
                        <div class="flex items-start">
                            <i class="bi bi-bag-check-fill text-3xl p-3 rounded-full mr-4 text-gray-700"
                                style="background-color: #e9ecef;"></i>
                            <div>
                                <h3 class="text-xl font-bold">Bayar Setelah Jadi</h3>
                                <p class="mt-2 text-sm text-gray-700">Pembayaran hanya dilakukan setelah website Anda
                                    selesai dan siap digunakan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-5xl mx-auto">
                    <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200 keunggulan-card">
                        <div class="flex items-start">
                            <i class="bi bi-headset text-3xl p-3 rounded-full mr-4 text-gray-700"
                                style="background-color: #e9ecef;"></i>
                            <div>
                                <h3 class="text-xl font-bold">Dukungan Pelanggan 24/7</h3>
                                <p class="mt-2 text-sm text-gray-700">Selalu siap membantu Anda kapan pun dibutuhkan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200 keunggulan-card">
                        <div class="flex items-start">
                            <i class="bi bi-globe-asia-australia text-3xl p-3 rounded-full mr-4 text-gray-700"
                                style="background-color: #e9ecef;"></i>
                            <div>
                                <h3 class="text-xl font-bold">Cakupan Nasional</h3>
                                <p class="mt-2 text-sm text-gray-700">Melayani pelanggan dari kota-kota besar seperti
                                    Jakarta, Surabaya, Bandung, hingga Bali dan Medan.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section id="visi-misi" class="text-white py-16 relative overflow-hidden rounded-2xl"
            style="background: linear-gradient(357deg,rgba(48, 45, 207, 1) 0%, rgba(12, 12, 128, 1) 0%, rgba(59, 59, 247, 1) 100%);">
            <div class="max-w-7xl mx-auto px-6 visi">

                <div class="mb-12 text-center">
                    <h2 class="text-4xl md:text-5xl font-extrabold leading-none">Visi Misi</h2>
                    <p class="text-lg text-gray-300 font-light mt-1">VOXELIGHT STUDIO</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16">

                    <div class="p-6 bg-white/10 rounded-xl shadow-lg">
                        <h3 class="text-3xl font-bold mb-4 border-b border-white/30 pb-2">Visi</h3>
                        <p class="text-xl font-light leading-relaxed">
                            Menjadi mitra terpercaya dalam memberikan solusi digital terbaik yang membantu transformasi
                            bisnis di seluruh Indonesia.
                        </p>
                    </div>
                    <div class="p-6 bg-white/10 rounded-xl shadow-lg">
                        <h3 class="text-3xl font-bold mb-4 border-b border-white/30 pb-2">Misi</h3>
                        <ul class="list-disc list-outside space-y-3 pl-5">
                            <li class="text-base font-light">
                                Menyediakan layanan pembuatan website dan aplikasi custom yang sesuai kebutuhan klien,
                                dengan fokus pada fungsionalitas dan kemudahan penggunaan.
                            </li>
                            <li class="text-base font-light">
                                Menerapkan standar desain yang modern, bersih, dan responsif untuk memastikan setiap produk
                                tampil profesional di semua perangkat.
                            </li>
                            <li class="text-base font-light">
                                Memberikan proses pengembangan yang transparan, cepat, dan efisien.
                            </li>
                            <li class="text-base font-light">
                                Mendukung UMKM, sekolah, dan organisasi lokal untuk go-digital melalui layanan yang
                                terjangkau dan dapat disesuaikan.
                            </li>
                            <li class="text-base font-light">
                                Menjaga kualitas layanan melalui peningkatan skill tim secara berkelanjutan dalam teknologi
                                terbaru.
                            </li>
                            <li class="text-base font-light">
                                Membangun hubungan jangka panjang dengan klien melalui komunikasi yang baik dan pelayanan
                                ramah.
                            </li>
                            <li class="text-base font-light">
                                Menyediakan layanan pemeliharaan (maintenance) dan dukungan teknis yang responsif.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="keunggulan-kami-light"
            class="text-gray-800 py-16 relative overflow-hidden rounded-2xl bg-white card-shadow">
            <div class="max-w-7xl mx-auto px-6">

                <div class="mb-12 text-center">
                    <h2 class="text-4xl md:text-5xl font-extrabold leading-none text-gray-900">Kenapa Memilih Kami?</h2>
                    <p class="text-lg text-gray-500 font-light mt-1">Keunggulan VOXELIGHT STUDIO</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                    <div
                        class="p-6 bg-gray-100 rounded-xl shadow-md flex flex-col items-center text-center border-t-4 border-blue-600">
                        <svg class="w-12 h-12 text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                        <h3 class="text-xl font-bold mb-2 text-gray-900">Kode Bersih & Terbaik</h3>
                        <p class="text-sm font-light text-gray-600">Kami memastikan kode yang rapi dan terstruktur untuk
                            performa cepat dan pemeliharaan mudah.</p>
                    </div>

                    <div
                        class="p-6 bg-gray-100 rounded-xl shadow-md flex flex-col items-center text-center border-t-4 border-blue-600">
                        <svg class="w-12 h-12 text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-1.25-3M3 17h18M6 10h12M3 14h18m-6-4h.01M12 7h.01M6 7h.01M18 7h.01">
                            </path>
                        </svg>
                        <h3 class="text-xl font-bold mb-2 text-gray-900">Desain Responsif</h3>
                        <p class="text-sm font-light text-gray-600">Produk Anda akan terlihat sempurna di semua perangkat,
                            mulai dari ponsel hingga desktop.</p>
                    </div>

                    <div
                        class="p-6 bg-gray-100 rounded-xl shadow-md flex flex-col items-center text-center border-t-4 border-blue-600">
                        <svg class="w-12 h-12 text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                            </path>
                        </svg>
                        <h3 class="text-xl font-bold mb-2 text-gray-900">Dukungan Responsif</h3>
                        <p class="text-sm font-light text-gray-600">Kami menyediakan dukungan teknis yang cepat dan ramah
                            untuk setiap masalah pasca-peluncuran.</p>
                    </div>

                    <div
                        class="p-6 bg-gray-100 rounded-xl shadow-md flex flex-col items-center text-center border-t-4 border-blue-600">
                        <svg class="w-12 h-12 text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <h3 class="text-xl font-bold mb-2 text-gray-900">Solusi Efisien Biaya</h3>
                        <p class="text-sm font-light text-gray-600">Kami menawarkan layanan berkualitas tinggi dengan harga
                            yang kompetitif dan transparan.</p>
                    </div>

                </div>
            </div>
        </section>

        <section id="paket-website-baru" class="bg-gray-50 py-16">
            <div class="max-w-7xl mx-auto px-6">

                <header class="text-left mb-12">
                    <p class="text-blue-600 font-semibold mb-2">Paket Jasa Website</p>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900">Pilih Paket Untuk Bisnis Anda</h1>
                </header>

                <div class="grid gap-8 lg:grid-cols-4 md:grid-cols-2">

                    <div class="bg-white rounded-xl p-6 shadow-xl transition duration-300 hover:shadow-2xl">
                        <div class="bg-gray-100 rounded-lg p-6 mb-4 flex flex-col items-center">
                            <div class="flex justify-center mb-4">
                                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900 text-center mb-4">Paket Silver</h2>
                            <p class="text-xs text-gray-600 text-center mb-6">Paket ini cocok untuk Anda yang baru memulai
                                bisnis dan membutuhkan website sederhana yang praktis.</p>
                            <div class="flex justify-center">
                                <span
                                    class="inline-block border border-gray-400 rounded-sm py-1 px-4 text-gray-800 font-bold text-sm">IDR.
                                    700K</span>
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <button
                                class="w-full bg-white border border-gray-300 text-gray-800 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail
                                Paket</button>
                        </div>

                        <p class="text-center text-xs text-gray-500 mb-4">Perpanjangan 900rb/tahun</p>

                        <a href="#"
                            class="block w-full bg-blue-700 text-white font-medium py-3 rounded-lg hover:bg-blue-800 transition duration-150 text-center text-sm">
                            <span class="flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z">
                                    </path>
                                </svg>
                                <span>Book Now</span>
                            </span>
                        </a>
                    </div>

                    <div class="bg-blue-700 rounded-xl p-6 shadow-2xl transition duration-300 transform scale-[1.05] z-10">
                        <div class="bg-blue-800 rounded-lg p-6 mb-4 flex flex-col items-center">
                            <div class="flex justify-center mb-4">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-white text-center mb-4">Paket Gold</h2>
                            <p class="text-xs text-blue-200 text-center mb-6">Paket ini ideal untuk Anda yang membutuhkan
                                website dengan fitur lengkap seperti e-commerce, blog, dan lainnya.</p>
                            <div class="flex justify-center">
                                <span
                                    class="inline-block border border-blue-400 rounded-sm py-1 px-4 text-white font-bold text-sm">IDR.
                                    1.6 JUTA</span>
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <button
                                class="w-full bg-white border border-white text-blue-700 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail
                                Paket</button>
                        </div>

                        <p class="text-center text-xs text-blue-200 mb-4">Perpanjangan 800rb/tahun</p>

                        <a href="#"
                            class="block w-full bg-blue-900 text-white font-medium py-3 rounded-lg hover:bg-blue-950 transition duration-150 text-center text-sm">
                            <span class="flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z">
                                    </path>
                                </svg>
                                <span>Book Now</span>
                            </span>
                        </a>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-xl transition duration-300 hover:shadow-2xl">
                        <div class="bg-gray-100 rounded-lg p-6 mb-4 flex flex-col items-center">
                            <div class="flex justify-center mb-4">
                                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900 text-center mb-4">Paket Diamond</h2>
                            <p class="text-xs text-gray-600 text-center mb-6">Paket ini cocok untuk Anda yang membutuhkan
                                website profil bisnis untuk meningkatkan kehadiran online.</p>
                            <div class="flex justify-center">
                                <span
                                    class="inline-block border border-gray-400 rounded-sm py-1 px-4 text-gray-800 font-bold text-sm">IDR.
                                    2 JUTA</span>
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <button
                                class="w-full bg-white border border-gray-300 text-gray-800 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail
                                Paket</button>
                        </div>

                        <p class="text-center text-xs text-gray-500 mb-4">Perpanjangan 1 Juta/tahun</p>

                        <a href="#"
                            class="block w-full bg-blue-700 text-white font-medium py-3 rounded-lg hover:bg-blue-800 transition duration-150 text-center text-sm">
                            <span class="flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z">
                                    </path>
                                </svg>
                                <span>Book Now</span>
                            </span>
                        </a>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-xl transition duration-300 hover:shadow-2xl">
                        <div class="bg-gray-100 rounded-lg p-6 mb-4 flex flex-col items-center">
                            <div class="flex justify-center mb-4">
                                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900 text-center mb-4">Paket Platinum</h2>
                            <p class="text-xs text-gray-600 text-center mb-6">Paket ini ideal untuk Anda yang membutuhkan
                                website dengan fitur komplete dan desain yang unik serta menarik.</p>
                            <div class="flex justify-center">
                                <span
                                    class="inline-block border border-gray-400 rounded-sm py-1 px-4 text-gray-800 font-bold text-sm">IDR.
                                    3 JUTA</span>
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <button
                                class="w-full bg-white border border-gray-300 text-gray-800 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail
                                Paket</button>
                        </div>

                        <p class="text-center text-xs text-gray-500 mb-4">Perpanjangan 50% per tahun</p>

                        <a href="#"
                            class="block w-full bg-blue-700 text-white font-medium py-3 rounded-lg hover:bg-blue-800 transition duration-150 text-center text-sm">
                            <span class="flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z">
                                    </path>
                                </svg>
                                <span>Book Now</span>
                            </span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <section id="fitur-paket" class="bg-gray-100 py-16">
            <div class="max-w-7xl mx-auto px-6">

                <header class="mb-12 flex justify-between items-center">
                    <div>
                        <p class="text-gray-600 font-medium mb-1">Apa yang akan Anda dapatkan?</p>
                        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900">Our Feature Package</h2>
                    </div>
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                        </path>
                    </svg>
                </header>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div
                        class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5a2.5 2.5 0 005 0V3.935m4 1.5a2.5 2.5 0 005 0V3.935A2.945 2.945 0 0020 3h-2.055a2.001 2.001 0 01-1.945-1.935M3.935 5.5A2.5 2.5 0 015.5 3.935V2h-.065M20 2v1.935A2.945 2.945 0 0017.065 5.5">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Gratis Domain & Hosting</h3>
                                <p class="text-sm text-gray-600">Setiap pembuatan website sudah termasuk hosting dan domain
                                    gratis. Pilih nama domain yang Anda inginkan, dan kami urus semuanya.</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21L15 15M17 10a7 7 0 10-14 0 7 7 0 0014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Sertifikat SSL Gratis</h3>
                                <p class="text-sm text-gray-600">Website Anda akan dilengkapi dengan sertifikat SSL gratis
                                    untuk memastikan keamanan dan meningkatkan kepercayaan pengguna.</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Desain Responsif</h3>
                                <p class="text-sm text-gray-600">Website akan tampil sempurna di berbagai perangkat,
                                    termasuk komputer, tablet, dan ponsel.</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Optimasi SEO</h3>
                                <p class="text-sm text-gray-600">Kami memastikan website Anda mudah ditemukan di mesin
                                    pencari seperti Google untuk meningkatkan daya jangkau.</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.75 17L9 20l-1 1h8l-1-1-1.25-3M3 17h18M6 10h12M3 14h18m-6-4h.01M12 7h.01M6 7h.01M18 7h.01">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Desain Modern</h3>
                                <p class="text-sm text-gray-600">Website Anda akan menggunakan desain modern dan teknologi
                                    terbaru untuk menjaga kesan profesional dan up-to-date.</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Layanan Konten & Copywriting</h3>
                                <p class="text-sm text-gray-600">Kami membantu menulis konten yang menarik dan efektif untuk
                                    meningkatkan interaksi dan konversi pengunjung.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="custom-app-dev-dark" class="bg-blue-900 text-white py-16"
            style="background: linear-gradient(357deg,rgba(48, 45, 207, 1) 0%, rgba(12, 12, 128, 1) 0%, rgba(59, 59, 247, 1) 100%);">
            <div class="max-w-7xl mx-auto px-6">

                <header class="mb-12">
                    <span
                        class="inline-block bg-amber-500 text-blue-900 text-xs font-semibold py-1 px-3 rounded-full mb-4 shadow-md">
                        Custom Apps & Program
                    </span>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight">
                        Custom Application Development <br>for Your Business Success!
                    </h1>
                    <p class="text-lg text-blue-200 mt-4 max-w-4xl">
                        Voxelight Studio menghadirkan solusi aplikasi dan program khusus untuk kebutuhan bisnis Anda.
                        Dengan teknologi modern,
                        kami membantu meningkatkan efisiensi dan pengalaman pelanggan, mendorong pertumbuhan bisnis Anda ke
                        level berikutnya.
                    </p>
                </header>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mt-16">

                    <div class="space-y-4">
                        <p class="text-lg font-bold text-white">Layanan yang Kami Tawarkan:</p>

                        <ul class="divide-y divide-blue-700">

                            <li
                                class="flex items-center space-x-3 py-3 hover:bg-blue-800 rounded-lg transition duration-150 p-2 -mx-2">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-base text-white font-medium">MOBILE APP DEVELOPMENT (ANDROID & IOS)</span>
                            </li>

                            <li
                                class="flex items-center space-x-3 py-3 hover:bg-blue-800 rounded-lg transition duration-150 p-2 -mx-2">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-base text-white font-medium">WEB APPLICATION DEVELOPMENT</span>
                            </li>

                            <li
                                class="flex items-center space-x-3 py-3 hover:bg-blue-800 rounded-lg transition duration-150 p-2 -mx-2">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-base text-white font-medium">E-COMMERCE SOLUTIONS</span>
                            </li>

                            <li
                                class="flex items-center space-x-3 py-3 hover:bg-blue-800 rounded-lg transition duration-150 p-2 -mx-2">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-base text-white font-medium">CUSTOM SOFTWARE DEVELOPMENT</span>
                            </li>

                            <li
                                class="flex items-center space-x-3 py-3 hover:bg-blue-800 rounded-lg transition duration-150 p-2 -mx-2">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-base text-white font-medium">API INTEGRATION SERVICES</span>
                            </li>

                            <li
                                class="flex items-center space-x-3 py-3 hover:bg-blue-800 rounded-lg transition duration-150 p-2 -mx-2">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-base text-white font-medium">UI/UX DESIGN</span>
                            </li>

                            <li
                                class="flex items-center space-x-3 py-3 hover:bg-blue-800 rounded-lg transition duration-150 p-2 -mx-2">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-base text-white font-medium">CLOUD-BASED APPLICATIONS</span>
                            </li>

                        </ul>
                    </div>

                    <div class="pt-6 relative">
                        <p class="text-lg font-bold text-blue-200">From Concept to Code – We Deliver Excellence.</p>
                        <h2 class="text-4xl font-extrabold text-white mt-2 mb-4">
                            Let's Build Your <span class="text-amber-500">Application</span> Today!
                        </h2>
                        <p class="text-base text-blue-200 mb-8">
                            Hubungi kami sekarang untuk konsultasi GRATIS dan mulai perjalanan Anda menuju solusi digital
                            yang luar biasa.
                        </p>

                        <button
                            class="bg-amber-500 text-blue-900 font-extrabold py-3 px-8 rounded-lg shadow-xl hover:bg-amber-600 transition duration-300 transform hover:scale-[1.02]">
                            KONSULTASI
                        </button>

                        <div class="mt-8 text-center lg:text-right">

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="portofolio-pelanggan" class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-6">

                <header class="mb-12">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight">
                        Lebih dari <span class="text-blue-600">1,000 pelanggan</span> di 6 bulan pertama
                    </h2>
                    <p class="text-xl text-gray-700 mt-2">
                        telah mempercayakan kebutuhan digital mereka kepada kami.
                    </p>
                </header>

                <hr class="mb-12 border-gray-200">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">E-commerce Hasil Bumi</p>
                        </div>
                    </div>

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">Rental Mobil & Pariwisata</p>
                        </div>
                    </div>

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">Dealer Otomotif & Alat Berat</p>
                        </div>
                    </div>

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">Jasa Kontraktor & Pertambangan</p>
                        </div>
                    </div>

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">Website Firma Hukum</p>
                        </div>
                    </div>

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">Toko Online Elektronik</p>
                        </div>
                    </div>

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">Lembaga Konsultasi Pendidikan</p>
                        </div>
                    </div>

                    <div
                        class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                        <div class="p-4 text-center">
                            <p class="text-sm font-semibold text-gray-800">Travel Umrah & Haji</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
@endsection
</body>

</html>