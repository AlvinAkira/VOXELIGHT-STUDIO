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

<body class="bg-white text-gray-900">

    <header class="fixed top-0 w-full bg-white shadow z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between py-3 px-6">
            <img src="https://i.ibb.co/Bw2vzpW/logo.png" class="h-10" />

            <nav class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="{{ route('home') }}" >Home</a>
                <a href="{{ route('tentang') }}">Tentang Kami</a>
                <a href="{{ route('layananweb') }}"class="text-blue-700">Layanan</a>
                <a href="#">Portofolio</a>
                <a href="#">Blog</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </nav>

            <i class="bi bi-search text-xl text-gray-700"></i>
        </div>
    </header>

    <div class="h-24"></div>

        <!-- =========================================
        HERO SECTION – Jasa Pembuatan Website Profesional
        ========================================= -->
    <section class="py-5 py-md-5" 
    style="padding-top: 4rem; padding-bottom: 4rem; background: #f5f7fc;">
    <div class="container" 
        style="max-width: 1280px; padding-left: 4rem; padding-right: 1.5rem;">

        <!-- HEADER SECTION -->
        <div class="mb-5 mb-md-5">
            <h1 class="fw-bold text-dark mb-3" 
                style="font-size: 2.5rem; line-height: 1.2;">
                Jasa Pembuatan Website <br> Profesional
            </h1>

            <p class="text-muted" 
               style="max-width: 600px; font-size: 0.95rem; line-height: 1.7;">
                Jasa pembuatan website profesional yang melayani area Jakarta, Surabaya,
                Sidoarjo, Bandung, Malang, Depok, Bekasi, Tangerang, Bali, Medan, Palembang,
                dan kota-kota besar lainnya di seluruh Indonesia. Hadir dengan desain modern,
                fitur lengkap, dan harga terjangkau untuk kebutuhan bisnis Anda.
            </p>
        </div>

        <div class="row align-items-center justify-content-between">

            <!-- LEFT SIDE (TEXT + BUTTON) -->
           <div class="col-lg-4 text-lg-end text-start mt-3 mt-lg-0 pt-1">
                    <a href="#"
                       class="px-4 py-2 rounded-lg text-white fw-semibold shadow d-inline-block"
                       style="
                            background: linear-gradient(135deg, #003cff, #001b99);
                            font-size:1rem;
                            transition:0.25s;
                        "
                        onmouseover="this.style.opacity='0.85'"
                        onmouseout="this.style.opacity='1'">
                        START NOW
                    </a>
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
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 text-center mb-4">Paket Silver</h2>
                        <p class="text-xs text-gray-600 text-center mb-6">Paket ini cocok untuk Anda yang baru memulai bisnis dan membutuhkan website sederhana yang praktis.</p>
                        <div class="flex justify-center">
                            <span class="inline-block border border-gray-400 rounded-sm py-1 px-4 text-gray-800 font-bold text-sm">IDR. 700K</span>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <button class="w-full bg-white border border-gray-300 text-gray-800 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail Paket</button>
                    </div>

                    <p class="text-center text-xs text-gray-500 mb-4">Perpanjangan 900rb/tahun</p>

                    <a href="#" class="block w-full bg-blue-700 text-white font-medium py-3 rounded-lg hover:bg-blue-800 transition duration-150 text-center text-sm">
                        <span class="flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z"></path>
                            </svg>
                            <span>Book Now</span>
                        </span>
                    </a>
                </div>

                <div class="bg-blue-700 rounded-xl p-6 shadow-2xl transition duration-300 transform scale-[1.05] z-10">
                    <div class="bg-blue-800 rounded-lg p-6 mb-4 flex flex-col items-center">
                        <div class="flex justify-center mb-4">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-white text-center mb-4">Paket Gold</h2>
                        <p class="text-xs text-blue-200 text-center mb-6">Paket ini ideal untuk Anda yang membutuhkan website dengan fitur lengkap seperti e-commerce, blog, dan lainnya.</p>
                        <div class="flex justify-center">
                            <span class="inline-block border border-blue-400 rounded-sm py-1 px-4 text-white font-bold text-sm">IDR. 1.6 JUTA</span>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <button class="w-full bg-white border border-white text-blue-700 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail Paket</button>
                    </div>

                    <p class="text-center text-xs text-blue-200 mb-4">Perpanjangan 800rb/tahun</p>

                    <a href="#" class="block w-full bg-blue-900 text-white font-medium py-3 rounded-lg hover:bg-blue-950 transition duration-150 text-center text-sm">
                        <span class="flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z"></path>
                            </svg>
                            <span>Book Now</span>
                        </span>
                    </a>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-xl transition duration-300 hover:shadow-2xl">
                    <div class="bg-gray-100 rounded-lg p-6 mb-4 flex flex-col items-center">
                        <div class="flex justify-center mb-4">
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 text-center mb-4">Paket Diamond</h2>
                        <p class="text-xs text-gray-600 text-center mb-6">Paket ini cocok untuk Anda yang membutuhkan website profil bisnis untuk meningkatkan kehadiran online.</p>
                        <div class="flex justify-center">
                            <span class="inline-block border border-gray-400 rounded-sm py-1 px-4 text-gray-800 font-bold text-sm">IDR. 2 JUTA</span>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <button class="w-full bg-white border border-gray-300 text-gray-800 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail Paket</button>
                    </div>

                    <p class="text-center text-xs text-gray-500 mb-4">Perpanjangan 1 Juta/tahun</p>

                    <a href="#" class="block w-full bg-blue-700 text-white font-medium py-3 rounded-lg hover:bg-blue-800 transition duration-150 text-center text-sm">
                        <span class="flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z"></path>
                            </svg>
                            <span>Book Now</span>
                        </span>
                    </a>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-xl transition duration-300 hover:shadow-2xl">
                    <div class="bg-gray-100 rounded-lg p-6 mb-4 flex flex-col items-center">
                        <div class="flex justify-center mb-4">
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.152A1.858 1.858 0 0112 2.766v15.358A1.858 1.858 0 0111.049 20.848m0-18.696L10 5m1.049-2.848L13 5m0 15.848A1.858 1.858 0 0112 18.234v-15.358A1.858 1.858 0 0113 2.152m0 18.696L14 19m-3.951-16.696L10 5m4.051-2.848L13 5m0 0L14 19m-3.951 16.696L10 19m-3.951-16.696L10 19m0 0L14 19"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 text-center mb-4">Paket Platinum</h2>
                        <p class="text-xs text-gray-600 text-center mb-6">Paket ini ideal untuk Anda yang membutuhkan website dengan fitur komplete dan desain yang unik serta menarik.</p>
                        <div class="flex justify-center">
                            <span class="inline-block border border-gray-400 rounded-sm py-1 px-4 text-gray-800 font-bold text-sm">IDR. 3 JUTA</span>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <button class="w-full bg-white border border-gray-300 text-gray-800 font-medium py-2 rounded-lg text-sm hover:bg-gray-100 transition duration-150">Detail Paket</button>
                    </div>

                    <p class="text-center text-xs text-gray-500 mb-4">Perpanjangan 50% per tahun</p>

                    <a href="#" class="block w-full bg-blue-700 text-white font-medium py-3 rounded-lg hover:bg-blue-800 transition duration-150 text-center text-sm">
                        <span class="flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.717 21 3 14.283 3 6V5z"></path>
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
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                    <div class="flex items-start space-x-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5a2.5 2.5 0 005 0V3.935m4 1.5a2.5 2.5 0 005 0V3.935A2.945 2.945 0 0020 3h-2.055a2.001 2.001 0 01-1.945-1.935M3.935 5.5A2.5 2.5 0 015.5 3.935V2h-.065M20 2v1.935A2.945 2.945 0 0017.065 5.5"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Gratis Domain & Hosting</h3>
                            <p class="text-sm text-gray-600">Setiap pembuatan website sudah termasuk hosting dan domain gratis. Pilih nama domain yang Anda inginkan, dan kami urus semuanya.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                    <div class="flex items-start space-x-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21L15 15M17 10a7 7 0 10-14 0 7 7 0 0014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Sertifikat SSL Gratis</h3>
                            <p class="text-sm text-gray-600">Website Anda akan dilengkapi dengan sertifikat SSL gratis untuk memastikan keamanan dan meningkatkan kepercayaan pengguna.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                    <div class="flex items-start space-x-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Desain Responsif</h3>
                            <p class="text-sm text-gray-600">Website akan tampil sempurna di berbagai perangkat, termasuk komputer, tablet, dan ponsel.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                    <div class="flex items-start space-x-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Optimasi SEO</h3>
                            <p class="text-sm text-gray-600">Kami memastikan website Anda mudah ditemukan di mesin pencari seperti Google untuk meningkatkan daya jangkau.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                    <div class="flex items-start space-x-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-1.25-3M3 17h18M6 10h12M3 14h18m-6-4h.01M12 7h.01M6 7h.01M18 7h.01"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Desain Modern</h3>
                            <p class="text-sm text-gray-600">Website Anda akan menggunakan desain modern dan teknologi terbaru untuk menjaga kesan profesional dan *up-to-date*.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-transparent hover:border-blue-600 transition duration-300">
                    <div class="flex items-start space-x-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Layanan Konten & Copywriting</h3>
                            <p class="text-sm text-gray-600">Kami membantu menulis konten yang menarik dan efektif untuk meningkatkan interaksi dan konversi pengunjung.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-5" style="background:#f5f7fc;">
    <div class="container max-w-7xl mx-auto px-4 pt-10 pb-10" style="max-width:1280px;">

        <div class="bg-white p-5 p-md-5 shadow-sm"
             style="
                border-radius: 22px;
                position: relative;
                overflow: hidden;
             ">
            
            <!-- BACKGROUND CIRCLES -->
            <div style="
                position:absolute; 
                top:0; 
                right:-120px; 
                width:520px; 
                height:520px; 
                background: radial-gradient(circle at center, transparent 35%, #eef2f7 36%, transparent 37%);
                background-size: 160px 160px;
                opacity:0.7;
             ">
            </div>

            <div class="row align-items-center justify-content-between position-relative">

                <!-- TEXT LEFT -->
                <div class="col-lg-8 mb-4">
                    <h2 class="fw-bold text-dark mb-3"
                        style="font-size:2.4rem; line-height:1.25;">
                        Percayakan kebutuhan digital Anda pada
                        <br>
                        <span style="color:#FFD400; font-weight:700;">VOXE</span><span style="color:#003CFF; font-weight:700;">LIGHT</span>
                        <span style="color:#000; font-weight:700;">STUDIO</span>
                    </h2>

                    <p class="text-muted"
                       style="font-size:1rem; max-width:1000px;">
                        Bersama-sama kita wujudkan website impian Anda dengan desain modern dan performa terbaik!
                    </p>
                </div>

                <!-- BUTTON RIGHT -->
                <div class="col-lg-4 text-lg-end text-start mt-3 mt-lg-0 pt-1">
                    <a href="#"
                       class="px-4 py-2 rounded-lg text-white fw-semibold shadow d-inline-block"
                       style="
                            background: linear-gradient(135deg, #003cff, #001b99);
                            font-size:1rem;
                            transition:0.25s;
                        "
                        onmouseover="this.style.opacity='0.85'"
                        onmouseout="this.style.opacity='1'">
                        START NOW
                    </a>
                </div>

            </div>
        </div>

    </div>
    </section>




    <footer class="bg-[#0D1B68] text-white py-5">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 px-6 mt-5">

            <div>
                <img src="https://i.ibb.co/Bw2vzpW/logo.png" class="h-16 mb-1" />
                <h3 class="font-semibold text-lg mb-3">Kontak Kami</h3>

                <p class="flex items-center mb-2 text-sm">
                    <i class="bi bi-telephone-fill mr-2"></i> +62 812-3456-7890
                </p>
                <p class="flex items-center mb-2 text-sm">
                    <i class="bi bi-envelope-fill mr-2"></i> support@voxelightstudio.com
                </p>
                <p class="flex items-center text-sm">
                    <i class="bi bi-geo-alt-fill mr-2"></i> Jakarta, Indonesia
                </p>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-3">Layanan</h3>
                <ul class="space-y-2 text-sm text-gray-200">
                    <li>Jasa Pembuatan Website</li>
                    <li>SEO Optimization</li>
                    <li>Branding Design</li>
                    <li>Management Iklan</li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-3">Paket Website</h3>
                <ul class="space-y-2 text-sm text-gray-200">
                    <li>Paket Silver</li>
                    <li>Paket Gold</li>
                    <li>Paket Platinum</li>
                    <li>Paket Custom</li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-3">Ikuti Kami</h3>
                <div class="flex space-x-4 text-2xl">
                    <i class="bi bi-facebook cursor-pointer hover:text-blue-300"></i>
                    <i class="bi bi-instagram cursor-pointer hover:text-pink-300"></i>
                    <i class="bi bi-tiktok cursor-pointer hover:text-gray-300"></i>
                    <i class="bi bi-youtube cursor-pointer hover:text-red-400"></i>
                </div>
            </div>

        </div>

        <div class="text-center text-sm text-gray-300 mt-10 pt-6 border-t border-gray-600">
            © 2025 VOXELIGHT STUDIO — All Rights Reserved.
        </div>
    </footer>

</body>

</html>