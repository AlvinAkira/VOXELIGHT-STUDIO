@extends('layouts.app')
@section('content')
<section class="bg-custom-darkblue text-white py-20 relative overflow-hidden" style="background: linear-gradient(357deg,rgba(48, 45, 207, 1) 0%, rgba(12, 12, 128, 1) 0%, rgba(59, 59, 247, 1) 100%);">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

            <div class="order-2 lg:order-1 flex justify-center lg:justify-start">
                <img src="images/logobgg.png" alt="" class="w-full max-w-lg h-auto" />
            </div>

            <div class="order-1 lg:order-2 text-center lg:text-left space-y-4 pt-10 lg:pt-0">
                <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
                    <span style="color:#FFD400; font-weight:700;">VOXE</span><span style="color:#11111; font-weight:700;">LIGHT</span>
                            <span style="color:#000; font-weight:700;">STUDIO</span>
                </h2>
                <p class="text-lg font-light leading-relaxed">
                    "Jasa pembuatan website profesional yang melayani area Jakarta, Surabaya, Sidoarjo, Bandung, Malang, Depok, Bekasi, Tangerang, Bali, Medan, Palembang, dan kota-kota besar lainnya di seluruh Indonesia. Hadir dengan desain modern, fitur lengkap, dan harga terjangkau untuk kebutuhan bisnis Anda!"
                </p>
            </div>

        </div>
    </div>
</section>

<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

            <div>
                <h4 class="text-sm font-semibold text-blue-600 mb-2">Profil Perusahaan</h4>
                <h3 class="text-4xl font-light mb-8">VOXELIGHT STUDIO</h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-gray-900 font-medium">Nama Perusahaan: VOXELIGHT</p>
                        <hr class="border-gray-300 mt-2">
                    </div>

                    <div>
                        <p class="text-gray-900 font-medium">Bidang Usaha: Jasa Pembuatan Website</p>
                        <hr class="border-gray-300 mt-2">
                    </div>

                    <div>
                        <p class="text-gray-900 font-medium">Berdiri Sejak: Juni 2024</p>
                        <hr class="border-gray-300 mt-2">
                    </div>

                    <div>
                        <p class="text-gray-900 font-medium">Jumlah Pelanggan: 1.000 Pelanggan Dalam 6 Bulan Pertama</p>
                        <hr class="border-gray-300 mt-2">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-4xl font-normal mb-6">Tentang VOXELIGHT STUDIO</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    VOXELIGHT STUDIO adalah sebuah software house berskala UMKM yang berfokus pada layanan
                    pembuatan website dan aplikasi custom sesuai kebutuhan klien. Kami membantu berbagai jenis
                    sektor — mulai dari sekolah, perusahaan, UKM, hingga bisnis jual-beli dan layanan jasa lainnya
                    — untuk memiliki solusi digital yang modern, fungsional, dan mudah digunakan.

                </p>
                <p class="text-gray-700 leading-relaxed">
                    Dengan mengutamakan kualitas, detail, serta tampilan yang clean dan profesional, Voxelight Studio
                    siap menjadi partner teknologi yang dapat diandalkan untuk mendukung perkembangan dan efisiensi bisnis Anda.
                </p>
            </div>

        </div>
    </div>
</section>

<section id="keunggulan" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-extrabold">Keunggulan Kami</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="p-6 h-full rounded-xl shadow-xl border-0 text-white"
                    style="background: linear-gradient(135deg, #3753e1, #1e3bb3);">
                    <div class="flex items-start">
                        <i class="bi bi-lightning-charge-fill text-3xl p-3 rounded-full mr-4" style="background-color: rgba(255, 255, 255, 0.1);"></i>
                        <div>
                            <h3 class="text-xl font-bold">Cepat & Profesional</h3>
                            <p class="mt-2 text-sm">Pengembangan website sesuai kebutuhan dalam waktu yang efisien.</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200">
                    <div class="flex items-start">
                        <i class="bi bi-tags-fill text-3xl p-3 rounded-full mr-4 text-gray-700" style="background-color: #e9ecef;"></i>
                        <div>
                            <h3 class="text-xl font-bold">Harga Transparan</h3>
                            <p class="mt-2 text-sm text-gray-700">Solusi terbaik dengan harga yang kompetitif.</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200">
                    <div class="flex items-start">
                        <i class="bi bi-bag-check-fill text-3xl p-3 rounded-full mr-4 text-gray-700" style="background-color: #e9ecef;"></i>
                        <div>
                            <h3 class="text-xl font-bold">Bayar Setelah Jadi</h3>
                            <p class="mt-2 text-sm text-gray-700">Pembayaran hanya dilakukan setelah website Anda selesai dan siap digunakan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-5xl mx-auto">
                <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200">
                    <div class="flex items-start">
                        <i class="bi bi-headset text-3xl p-3 rounded-full mr-4 text-gray-700" style="background-color: #e9ecef;"></i>
                        <div>
                            <h3 class="text-xl font-bold">Dukungan Pelanggan 24/7</h3>
                            <p class="mt-2 text-sm text-gray-700">Selalu siap membantu Anda kapan pun dibutuhkan.</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 h-full bg-gray-100 rounded-xl border border-gray-200">
                    <div class="flex items-start">
                        <i class="bi bi-globe-asia-australia text-3xl p-3 rounded-full mr-4 text-gray-700" style="background-color: #e9ecef;"></i>
                        <div>
                            <h3 class="text-xl font-bold">Cakupan Nasional</h3>
                            <p class="mt-2 text-sm text-gray-700">Melayani pelanggan dari kota-kota besar seperti Jakarta, Surabaya, Bandung, hingga Bali dan Medan.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section id="visi-misi" class="text-white py-16 relative overflow-hidden rounded-2xl" style="background: linear-gradient(357deg,rgba(48, 45, 207, 1) 0%, rgba(12, 12, 128, 1) 0%, rgba(59, 59, 247, 1) 100%);">
        <div class="max-w-7xl mx-auto px-6 visi">

            <div class="mb-12 text-center">
                <h2 class="text-4xl md:text-5xl font-extrabold leading-none">Visi Misi</h2>
                <p class="text-lg text-gray-300 font-light mt-1">VOXELIGHT STUDIO</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16">

                <div class="p-6 bg-white/10 rounded-xl shadow-lg">
                    <h3 class="text-3xl font-bold mb-4 border-b border-white/30 pb-2">Visi</h3>
                    <p class="text-xl font-light leading-relaxed">
                        Menjadi mitra terpercaya dalam memberikan solusi digital terbaik yang membantu transformasi bisnis di seluruh Indonesia.
                    </p>
                </div>
                <div class="p-6 bg-white/10 rounded-xl shadow-lg">
                    <h3 class="text-3xl font-bold mb-4 border-b border-white/30 pb-2">Misi</h3>
                    <ul class="list-disc list-outside space-y-3 pl-5">
                        <li class="text-base font-light">
                            Menyediakan layanan pembuatan website dan aplikasi custom yang sesuai kebutuhan klien, dengan fokus pada fungsionalitas dan kemudahan penggunaan.
                        </li>
                        <li class="text-base font-light">
                            Menerapkan standar desain yang modern, bersih, dan responsif untuk memastikan setiap produk tampil profesional di semua perangkat.
                        </li>
                        <li class="text-base font-light">
                            Memberikan proses pengembangan yang transparan, cepat, dan efisien.
                        </li>
                        <li class="text-base font-light">
                            Mendukung UMKM, sekolah, dan organisasi lokal untuk go-digital melalui layanan yang terjangkau dan dapat disesuaikan.
                        </li>
                        <li class="text-base font-light">
                            Menjaga kualitas layanan melalui peningkatan skill tim secara berkelanjutan dalam teknologi terbaru.
                        </li>
                        <li class="text-base font-light">
                            Membangun hubungan jangka panjang dengan klien melalui komunikasi yang baik dan pelayanan ramah.
                        </li>
                        <li class="text-base font-light">
                            Menyediakan layanan pemeliharaan (maintenance) dan dukungan teknis yang responsif.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>


@endsection