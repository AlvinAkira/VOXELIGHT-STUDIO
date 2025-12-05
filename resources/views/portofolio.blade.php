@extends('layouts.app')
@section('content')

<section id="cta-akhir" class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="bg-white p-10 md:p-16 rounded-3xl shadow-2xl relative overflow-hidden">
            
            <div class="flex flex-col md:flex-row items-center justify-between relative z-10">
                
                <div class="max-w-3xl text-center md:text-left mb-8 md:mb-0">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-snug">
                        Percayakan kebutuhan digital Anda pada <span style="color:#FFD400; font-weight:700;">VOXE</span><span style="color:#003CFF; font-weight:700;">LIGHT</span>
                            <span style="color:#000; font-weight:700;">STUDIO</span>
                    </h2>
                    <p class="text-lg text-gray-600 mt-3">
                        Bersama kami, wujudkan ide Anda menjadi solusi digital yang luar biasa.
                    </p>
                </div>

                <div class="flex-shrink-0">
                    <a href="#" class="inline-block bg-blue-900 text-white font-semibold py-3 px-8 rounded-lg shadow-xl hover:bg-blue-800 transition duration-300 transform hover:scale-[1.05]">
                        START NOW
                    </a>
                </div>
            </div>
            
            <div class="absolute inset-0 opacity-10">
                <div class="absolute right-0 top-0 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
                <div class="absolute left-0 bottom-0 w-64 h-64 bg-blue-200 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
            </div>

        </div>
    </div>
</section>

<section id="portofolio-website" class="bg-white py-16">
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

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-green-200 flex items-center justify-center p-4">
                   <img src="/images/ecom.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website E-commerce Hasil Bumi</p>
                </div>
            </div>

            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-blue-100 flex items-center justify-center p-4">
                    <img src="/images/mobil.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website Rental Mobil & Pariwisata</p>
                </div>
            </div>

            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-orange-100 flex items-center justify-center p-4">
                    <img src="/images/dealer.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website Dealer Otomotif & Alat Berat</p>
                </div>
            </div>

            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-yellow-100 flex items-center justify-center p-4">
                    <img src="/images/tambang.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website Jasa Kontraktor & Pertambangan</p>
                </div>
            </div>
            
            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-gray-700 flex items-center justify-center p-4">
                    <img src="/images/hukum.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website Firma Hukum</p>
                </div>
            </div>

            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-blue-200 flex items-center justify-center p-4">
                    <img src="/images/toko.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website Toko Online Elektronik</p>
                </div>
            </div>

            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-blue-300 flex items-center justify-center p-4">
                    <img src="/images/lkp.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website Lembaga Konsultasi Pendidikan</p>
                </div>
            </div>

            <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                <div class="aspect-w-16 aspect-h-9 w-full h-auto bg-green-100 flex items-center justify-center p-4">
                    <img src="/images/haji.png" alt="">
                </div>
                <div class="p-4 text-center">
                    <p class="text-sm font-semibold text-gray-800">Website Travel Umrah & Haji</p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection