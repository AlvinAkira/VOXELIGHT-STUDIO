<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'VOXELIGHT STUDIO')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script>
        // Konfigurasi Tailwind CSS (termasuk custom-darkblue)
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'custom-darkblue': '#0a379eff', // Warna biru gelap
                    }
                }
            }
        }
    </script>

    <!-- Properti Smooth Scrolling (Opsional, hanya jika tautan adalah anchor) -->
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-white text-gray-900">

    <!-- HEADER/NAVBAR -->
    <header id="main-navbar" class="fixed top-0 w-full bg-white shadow z-50 transition duration-300">
        <div class="max-w-7xl mx-auto flex items-center justify-between py-3 px-6">
            <img src="images/logobgg.png" class="h-12" alt="Voxelight Logo" />

            <nav class="hidden md:flex space-x-8 text-sm font-medium">

                {{-- 1. Tautan HOME --}}
                @php $homeRoute = route('home'); @endphp
                <a href="{{ $homeRoute }}"
                    class="
                       @if(url()->current() === $homeRoute) 
                           text-custom-darkblue font-bold 
                       @else 
                           text-gray-600 hover:text-custom-darkblue 
                       @endif
                   ">
                    Home
                </a>

                {{-- 2. Tautan TENTANG KAMI --}}
                @php $tentangRoute = route('tentang'); @endphp
                <a href="{{ $tentangRoute }}"
                    class="
                       @if(url()->current() === $tentangRoute) 
                           text-custom-darkblue font-bold 
                       @else 
                           text-gray-600 hover:text-custom-darkblue 
                       @endif
                       ">
                    Tentang Kami
                </a>

                {{-- 3. DROPDOWN LAYANAN (Cek jika rute saat ini dimulai dengan '/layanan' atau rute spesifik) --}}
                <button id="dropdownNvbarButton" data-dropdown-toggle="dropdownNavbar"
                    class="
                        flex items-center justify-between w-full py-2 px-3 rounded font-medium md:w-auto md:hover:bg-transparent md:border-0 md:p-0 
                        @if(request()->routeIs('layananweb')) 
                            text-custom-darkblue font-bold 
                        @else 
                            text-gray-600 hover:text-custom-darkblue 
                        @endif
                    ">
                    Layanan
                    <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <div id="dropdownNavbar" class="z-10 hidden bg-white border rounded-lg shadow-lg w-44">
                    <ul class="p-2 text-sm text-gray-700 font-medium" aria-labelledby="dropdownNvbarButton">
                        <li>
                            <a href="{{ route('layananweb') }}" class="inline-flex items-center w-full p-2 hover:bg-gray-100 rounded 
                                @if(request()->routeIs('layananweb')) text-custom-darkblue font-bold @endif">
                                Jasa Pembuatan Website
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('seo') }}" class="inline-flex items-center w-full p-2 hover:bg-gray-100 rounded 
                                @if(request()->routeIs('seo')) text-custom-darkblue font-bold @endif">
                                SEO
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('apk') }}" class="inline-flex items-center w-full p-2 hover:bg-gray-100 rounded 
                                @if(request()->routeIs('apk')) text-custom-darkblue font-bold @endif">
                                Pembuatan Aplikasi
                            </a>
                        </li>
                        {{-- Tambahkan tautan Layanan lainnya di sini --}}
                    </ul>
                </div>

                {{-- 4. Tautan PORTOFOLIO --}}
                @php $portofolioRoute = route('portofolio'); /* Ganti dengan route('portofolio') jika ada */ @endphp
                <a href="{{ $portofolioRoute }}" class="
                       @if(url()->current() === $portofolioRoute) 
                           text-custom-darkblue font-bold 
                       @else 
                           text-gray-600 hover:text-custom-darkblue 
                       @endif
                   ">
                    Portofolio
                </a>

                {{-- 5. Tautan KONTAK --}}
                @php $kontakRoute = route('kontak'); @endphp
                <a href="{{ $kontakRoute }}"
                    class="
                       @if(url()->current() === $kontakRoute) 
                           text-custom-darkblue font-bold 
                       @else 
                           text-gray-600 hover:text-custom-darkblue 
                       @endif
                   ">
                    Kontak
                </a>
            </nav>

            <i class="bi bi-search text-xl text-gray-700"></i>
        </div>
    </header>

    <!-- MAIN CONTENT AREA -->
    <!-- Di sini adalah tempat konten spesifik setiap halaman akan dimasukkan -->
    <main class="pt-20">
        @yield('content')
    </main>
    <!-- END MAIN CONTENT AREA -->

    <!-- FOOTER -->
    <footer class="bg-[#0D1B68] text-white py-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 px-6">

            <div>
                <img src="images/logof.png" class="h-20 mb-4" alt="Logo Voxelight" />
                <h3 class="font-semibold text-lg mb-3">Kontak Kami</h3>

                <p class="flex items-center mb-2 text-sm text-gray-300">
                    <svg class="w-4 h-4 mr-2 text-blue-300" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.14 7.6a1 1 0 00-1.414 0l-1.414 1.414a.5.5 0 01-.707 0L10.32 7.02a1 1 0 00-1.414 0L7.492 8.434a1 1 0 000 1.414l.707.707a.5.5 0 010 .707l-2.828 2.828a.5.5 0 01-.707 0L3.14 11.834a1 1 0 00-1.414 1.414l3.535 3.536a3 3 0 004.243 0l6.364-6.364a3 3 0 000-4.243z"></path>
                    </svg>
                    +62 812-3456-7890
                </p>
                <p class="flex items-center mb-2 text-sm text-gray-300">
                    <svg class="w-4 h-4 mr-2 text-blue-300" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"></path>
                    </svg>
                    support@voxelightstudio.com
                </p>
                <p class="flex items-center text-sm text-gray-300">
                    <svg class="w-4 h-4 mr-2 text-blue-300" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"></path>
                    </svg>
                    Jakarta, Indonesia
                </p>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-4">Layanan</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">Jasa Pembuatan Website</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">SEO Optimization</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">Branding Design</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">Management Iklan</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-4">Paket Website</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">Paket Silver</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">Paket Gold</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">Paket Platinum</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-300 transition duration-150">Paket Custom</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-4">Ikuti Kami</h3>
                <div class="flex space-x-4 text-2xl">
                    <a href="#" class="text-gray-300 hover:text-blue-500 transition duration-150">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 12v2h2v-2h-2zm-6 2v-2h2v2H8zm8 4v-2h-2v2h2zm-8 0v-2h2v2H8zm12 0h-4v-4h4v4zm-8 0h-4v-4h4v4zm12-8v2h-2v-2h2zm-8 0v2h-2v-2h2zm12-4V4H4v4h16z"></path>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-pink-400 transition duration-150">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zm5 0a.5.5 0 100 1 .5.5 0 000-1zM17 6h1a2 2 0 012 2v1h-3V6zM6 18h12a2 2 0 002-2v-3h-3v-2h-2v2h-3v-2H9v2H6v3a2 2 0 002 2z"></path>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-gray-400 transition duration-150">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22 6.5C22 7.32843 21.3284 8 20.5 8H3.5C2.67157 8 2 7.32843 2 6.5C2 5.67157 2.67157 5 3.5 5H20.5C21.3284 5 22 5.67157 22 6.5ZM22 17.5C22 18.3284 21.3284 19 20.5 19H3.5C2.67157 19 2 18.3284 2 17.5C2 16.6716 2.67157 16 3.5 16H20.5C21.3284 16 22 16.6716 22 17.5ZM22 12C22 12.8284 21.3284 13.5 20.5 13.5H3.5C2.67157 13.5 2 12.8284 2 12C2 11.1716 2.67157 10.5 3.5 10.5H20.5C21.3284 10.5 22 11.1716 22 12Z"></path>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-red-500 transition duration-150">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21.5 8.125A2.375 2.375 0 0019.125 5.75H4.875A2.375 2.375 0 002.5 8.125v7.75C2.5 17.328 3.672 18.5 4.875 18.5h14.25a2.375 2.375 0 002.375-2.375v-7.75zM10 15V9l5 3-5 3z"></path>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        <div class="text-center text-sm text-gray-400 mt-10 pt-9 border-t border-gray-700">
            &copy; 2025 VOXELIGHT STUDIO — All Rights Reserved.
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
    <script>
        // Menggunakan Timeline untuk mengurutkan animasi
        const tl = gsap.timeline({
            defaults: {
                duration: 0.8,
                ease: "power2.out"
            }
        });

        // Animasi Teks dan Tombol (Fading Up Sequence)
        tl.fromTo("#intro-text", {
                y: 30,
                opacity: 0
            }, {
                y: 0,
                opacity: 1
            }, 0.2) // Mulai di detik 0.2
            .fromTo("#heading", {
                y: 30,
                opacity: 0
            }, {
                y: 0,
                opacity: 1
            }, "-=0.5") // Mulai 0.5 detik sebelum animasi sebelumnya selesai
            .fromTo("#paragraph", {
                y: 30,
                opacity: 0
            }, {
                y: 0,
                opacity: 1
            }, "-=0.5")
            .fromTo("#cta-button", {
                y: 30,
                opacity: 0
            }, {
                y: 0,
                opacity: 1
            }, "-=0.5");

        // Animasi Gambar (Fade In dengan sedikit Scale)
        gsap.fromTo("#hero-image", {
            opacity: 0,
            scale: 0.95
        }, {
            opacity: 1,
            scale: 1,
            duration: 1.2,
            ease: "power3.out",
            delay: 0.5
        });

        // Daftarkan ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // Timeline untuk Animasi Stats (Kolom 1)
    const statsTl = gsap.timeline({
        scrollTrigger: {
            trigger: "#stats-section",
            start: "top 80%", // Mulai animasi ketika 80% dari bagian atas section masuk layar
            toggleActions: "play none none none" // Hanya putar sekali (play)
        }
    });

    // 1. Animasi muncul (Fade Up) untuk setiap Stat
    statsTl.from(["#stat-1", "#stat-2", "#stat-3"], {
        y: 50,
        opacity: 0,
        stagger: 0.2, // Jeda 0.2 detik antar stat
        duration: 0.8,
        ease: "power2.out"
    });

    // 2. Animasi Gambar Tengah, Teks Tengah, dan Gambar Samping (Slide In dari Kanan)
    gsap.from(["#center-image", "#center-text", "#side-image"], {
        x: 50,
        opacity: 0,
        stagger: 0.3, // Jeda antar elemen
        duration: 1,
        ease: "power3.out",
        scrollTrigger: {
            trigger: "#stats-section",
            start: "top 80%", 
            toggleActions: "play none none none"
        }
    });

    // 3. Animasi Angka Penghitung (Counting Up)
    document.querySelectorAll('.stat-number').forEach(el => {
        const target = parseInt(el.getAttribute('data-target'));
        const isClientCount = target > 100; // Untuk menentukan format (ribuan)

        gsap.fromTo(el, { innerText: 0 }, {
            innerText: target,
            duration: 1.5,
            ease: "power1.out",
            snap: { innerText: 1 }, // Memastikan angka selalu bulat
            scrollTrigger: {
                trigger: el,
                start: "top 90%",
                toggleActions: "play none none none",
            },
            onUpdate: function() {
                // Formatting untuk Klien Kami (1000)
                if (isClientCount) {
                    el.innerText = Math.round(this.targets()[0].innerText).toLocaleString('id-ID');
                } else {
                    el.innerText = Math.round(this.targets()[0].innerText);
                }
            }
        });
    });

    // Animasi: Gambar masuk dari kiri
    tl.fromTo("#image-container", 
        { x: -100, opacity: 0 }, 
        { x: 0, opacity: 1, duration: 1.2 }
    );

    // Animasi: Teks (Judul) masuk dari kanan, dimulai sedikit lebih lambat
    tl.fromTo("#title-text", 
        { x: 50, opacity: 0 }, 
        { x: 0, opacity: 1, duration: 0.8 }, 
        "-=0.7" // Mulai 0.7 detik sebelum animasi gambar selesai
    );

    // Animasi: Paragraf deskripsi, muncul setelah judul
    tl.fromTo("#desc-text", 
        { y: 20, opacity: 0 }, 
        { y: 0, opacity: 1, duration: 0.7 }, 
        "-=0.5" // Mulai 0.5 detik sebelum animasi judul selesai
    );

    gsap.registerPlugin(ScrollTrigger);

    // ===================================
    // Animasi Bagian 1: PROFIL PERUSAHAAN
    // ===================================

    // Timeline untuk efek muncul bersamaan saat section terlihat
    const profilTl = gsap.timeline({
        scrollTrigger: {
            trigger: "#profil-content",
            start: "top 85%", // Mulai animasi ketika 85% dari bagian atas section masuk layar
            toggleActions: "play none none none"
        }
    });

    // 1. Kolom Kiri (Data Profil) - Slide In dari Kiri
    profilTl.from("#profil-data", {
        x: -50,
        opacity: 0,
        duration: 1.2,
        ease: "power3.out"
    });

    // 2. Kolom Kanan (Tentang Kami) - Slide In dari Kanan
    profilTl.from("#profil-text", {
        x: 50,
        opacity: 0,
        duration: 1.2,
        ease: "power3.out"
    }, "<"); // "<" (Previous) memastikan animasi ini dimulai pada saat yang sama dengan animasi sebelumnya

    // 3. Animasi Item Data (Setiap baris data muncul berurutan)
    gsap.from(".profil-item", {
        y: 20,
        opacity: 0,
        stagger: 0.1, // Jeda cepat 0.1 detik antar item
        duration: 0.5,
        ease: "power1.out",
        scrollTrigger: {
            trigger: "#profil-data",
            start: "top 85%",
            toggleActions: "play none none none"
        }
    });


    // ===================================
    // Animasi Bagian 2: KEUNGGULAN KAMI
    // ===================================

    // 1. Judul Keunggulan
    gsap.from("#keunggulan-title", {
        y: 30,
        opacity: 0,
        duration: 1,
        ease: "power2.out",
        scrollTrigger: {
            trigger: "#keunggulan-title",
            start: "top 90%",
            toggleActions: "play none none none"
        }
    });

    // 2. Kartu Keunggulan (Cards) - Staggered Fade Up
    gsap.from(".keunggulan-card", {
        y: 50, // Mulai 50px di bawah posisi akhir
        opacity: 0,
        stagger: 0.15, // Jeda 0.15 detik antar kartu
        duration: 0.8,
        ease: "back.out(1.1)", // Efek pegas yang bagus
        scrollTrigger: {
            trigger: "#keunggulan",
            start: "top 75%", // Mulai animasi ketika 75% dari bagian atas section masuk layar
            toggleActions: "play none none none"
        }
    });

    gsap.registerPlugin(ScrollTrigger);

    // ===================================
    // Animasi Bagian 1: VISI MISI
    // ===================================

    // Tambahkan ID pada HTML: #visi-card dan #misi-card
    const visiMisiTl = gsap.timeline({
        scrollTrigger: {
            trigger: "#visi-misi",
            start: "top 85%",
            toggleActions: "play none none none"
        }
    });

    // Visi (Kiri) - Slide In dari Kiri
    visiMisiTl.from("#visi-misi .p-6:first-child", {
        x: -100,
        opacity: 0,
        duration: 1.2,
        ease: "power3.out"
    });

    // Misi (Kanan) - Slide In dari Kanan
    visiMisiTl.from("#visi-misi .p-6:last-child", {
        x: 100,
        opacity: 0,
        duration: 1.2,
        ease: "power3.out"
    }, "<"); // Mulai pada saat yang sama dengan Visi


    // ===================================
    // Animasi Bagian 2: KEUNGGULAN KAMI (LIGHT)
    // ===================================

    // Tambahkan kelas pada HTML: .keunggulan-light-card
    const keunggulanLightTl = gsap.timeline({
        scrollTrigger: {
            trigger: "#keunggulan-kami-light",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });
    
    // Judul
    keunggulanLightTl.from("#keunggulan-kami-light h2", {
        y: 30,
        opacity: 0,
        duration: 0.8,
        ease: "power2.out"
    });

    // Kartu Keunggulan - Staggered Fade Up
    keunggulanLightTl.from("#keunggulan-kami-light .grid > div", {
        y: 50,
        opacity: 0,
        stagger: 0.15, // Jeda 0.15 detik antar kartu
        duration: 0.8,
        ease: "back.out(1.1)"
    }, "-=0.5"); // Mulai sebelum judul selesai


    gsap.registerPlugin(ScrollTrigger);
    
    
    // Pastikan kedua library ini sudah dimuat dan didaftarkan
    // gsap.registerPlugin(ScrollTrigger); 

    // ===================================
    // Animasi Bagian: PAKET WEBSITE BARU
    // ===================================

    const paketWebsiteBaruTl = gsap.timeline({
        scrollTrigger: {
            // Targetkan ID section yang Anda berikan
            trigger: "#paket-website-baru", 
            // Mulai animasi ketika bagian atas section mencapai 75% dari viewport
            start: "top 75%", 
            // Aksi: play, none, none, none (putar sekali saat memasuki viewport)
            toggleActions: "play none none none" 
        }
    });

    // 1. Animasi Header (Slide In dari Kiri)
    paketWebsiteBaruTl.from("#paket-website-baru header", {
        x: -50,
        opacity: 0, 
        duration: 1,
        ease: "power2.out"
    });


    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.getElementById('main-navbar');
        // Tentukan ambang batas scroll (scroll point) di mana navbar akan berubah
        const scrollThreshold = 50; 

        function handleScroll() {
            if (window.scrollY > scrollThreshold) {
                // Saat discroll ke bawah
                // Ganti 'bg-white' dengan 'bg-white/90' untuk sedikit transparan
                // Anda juga bisa mengurangi shadow jika mau
                navbar.classList.remove('bg-white', 'shadow');
                navbar.classList.add('bg-white/90', 'shadow-md'); 
            } else {
                // Saat berada di bagian atas
                // Kembalikan ke keadaan awal
                navbar.classList.remove('bg-white/90', 'shadow-md'); 
                navbar.classList.add('bg-white', 'shadow');
            }
        }

        // Jalankan fungsi saat scroll
        window.addEventListener('scroll', handleScroll);
        
        // Jalankan fungsi sekali saat dimuat untuk menangani kasus refresh di tengah halaman
        handleScroll();
    });
    </script>
</body>

</html>