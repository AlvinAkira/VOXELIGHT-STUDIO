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
                <a href="{{ route('layananweb') }}">Layanan</a>
                <a href="#">Portofolio</a>
                <a href="#">Blog</a>
                <a href="{{ route('kontak') }}"class="text-blue-700">Kontak</a>
            </nav>

            <i class="bi bi-search text-xl text-gray-700"></i>
        </div>
    </header>

    <!-- SPACER BIAR TIDAK KETUTUP NAVBAR -->
    <div class="h-24"></div>

    <section class="py-10 bg-[#f5f7fc]">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- LEFT CARD -->
                <div class="bg-[#f1f1f1] p-8 rounded-xl shadow-sm">
                    <h2 class="text-3xl font-bold mb-1">
                        <span class="text-[#003CFF]">Get</span> in touch!
                    </h2>

                    <p class="text-gray-700 font-semibold mb-4">Our Detail Contact</p>

                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        Hubungi tim marketing kami dan bawa bisnis Anda
                        ke level yang lebih tinggi dengan website modern,
                        profesional, dan optimal.
                    </p>

                    <div class="w-12 h-[2px] bg-[#003CFF] mb-6"></div>

                    <!-- CONTACT LIST -->
                    <div class="space-y-6">

                        <div class="flex items-start space-x-4">
                            <div class="text-[#003CFF] text-2xl">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Get in touch</p>
                                <p class="font-semibold text-gray-700">+62 8956 0593 0680 / Whatsapp</p>
                            </div>
                        </div>

                        <hr>

                        <div class="flex items-start space-x-4">
                            <div class="text-[#003CFF] text-2xl">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Email Support</p>
                                <p class="font-semibold text-gray-700">support@voxelightstudio.com</p>
                            </div>
                        </div>

                        <hr>

                        <div class="flex items-start space-x-4">
                            <div class="text-[#003CFF] text-2xl">
                                <i class="bi bi-share-fill"></i>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Find Us On</p>
                                <p class="font-semibold text-gray-700">Our Social Media</p>
                            </div>
                        </div>

                        <!-- SOCIAL ICONS -->
                        <div class="flex space-x-4 mt-3 text-xl text-gray-700">
                            <i class="bi bi-facebook hover:text-blue-600 cursor-pointer"></i>
                            <i class="bi bi-instagram hover:text-pink-500 cursor-pointer"></i>
                            <i class="bi bi-twitter hover:text-blue-400 cursor-pointer"></i>
                            <i class="bi bi-youtube hover:text-red-500 cursor-pointer"></i>
                        </div>

                    </div>
                </div>

                <!-- RIGHT FORM -->
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <h2 class="text-2xl font-semibold mb-6">Tinggalkan Pesan</h2>

                    <form action="#" method="POST" class="space-y-4">

                        <div>
                            <label class="text-sm font-medium text-gray-700">Nama</label>
                            <input type="text"
                                class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Email</label>
                            <input type="email"
                                class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">No. Telp</label>
                            <input type="text"
                                class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Pesan</label>
                            <textarea rows="5"
                                    class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-1 focus:ring-blue-500"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-2 text-center text-white font-semibold rounded-lg shadow-md"
                                style="
                                    background: linear-gradient(135deg, #003cff, #001b99);
                                    letter-spacing: 1px;
                                ">
                            SUBMIT
                        </button>

                    </form>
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