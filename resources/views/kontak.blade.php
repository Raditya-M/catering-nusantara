@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<!-- HERO CONTACT -->
<section class="relative bg-white py-20 lg:py-28 px-6 overflow-hidden">

    <!-- Decorative -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-72 h-72 bg-amber-100/40 rounded-full blur-3xl"></div>

    <div class="relative max-w-4xl mx-auto text-center">

        <div class="inline-flex items-center gap-2 mb-5 px-4 py-2
                    bg-amber-100 text-amber-700 text-xs font-bold
                    uppercase tracking-wider rounded-md">
            <i class="fa-solid fa-comments"></i>
            Mari Terhubung
        </div>

        <h1 class="text-4xl sm:text-5xl lg:text-6xl
                   font-extrabold text-stone-900
                   tracking-tight leading-tight">
            Ada yang Ingin
            <span class="text-amber-600">Ditanyakan?</span>
        </h1>

        <p class="max-w-2xl mx-auto mt-5
                  text-stone-500 text-sm lg:text-base
                  leading-relaxed">
            Kami siap membantu Anda menemukan pilihan catering yang tepat.
            Hubungi kami untuk mendapatkan informasi mengenai menu,
            pemesanan, maupun kebutuhan acara Anda.
        </p>

        <div class="flex items-center justify-center gap-2 mt-7">
            <span class="w-8 h-px bg-amber-500"></span>
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            <span class="w-8 h-px bg-amber-500"></span>
        </div>

    </div>

</section>


<!-- CONTACT OPTIONS -->
<section class="relative bg-stone-50 py-16 lg:py-24 px-6 lg:px-14">

    <div class="max-w-6xl mx-auto">

        <!-- Section Heading -->
        <div class="text-center max-w-2xl mx-auto mb-12 lg:mb-14">

            <span class="text-amber-600 text-sm font-bold uppercase tracking-wider">
                Temukan Kami
            </span>

            <h2 class="mt-2 text-3xl sm:text-4xl
                       font-extrabold text-stone-900 tracking-tight">
                Kami Senang Mendengar
                <span class="text-amber-600">dari Anda</span>
            </h2>

            <p class="mt-4 text-stone-500 text-sm lg:text-base leading-relaxed">
                Pilih cara yang paling nyaman untuk menghubungi kami.
                Tim kami akan dengan senang hati membantu Anda.
            </p>

        </div>


        <!-- CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-7 lg:gap-9
                    max-w-4xl mx-auto">


            <!-- WHATSAPP -->
            <div
                class="group relative bg-white rounded-2xl
                       border border-stone-200
                       p-8 lg:p-10
                       shadow-sm
                       hover:shadow-xl hover:-translate-y-2
                       transition-all duration-300
                       text-center overflow-hidden"
            >

                <!-- Top Accent -->
                <div
                    class="absolute top-0 left-0 right-0 h-1
                           bg-gradient-to-r from-amber-400
                           via-amber-500 to-amber-600
                           scale-x-0 group-hover:scale-x-100
                           transition-transform duration-300 origin-left"
                ></div>


                <!-- Icon -->
                <div
                    class="w-16 h-16 mx-auto mb-6
                           rounded-2xl
                           bg-amber-100 text-amber-600
                           flex items-center justify-center
                           text-2xl
                           group-hover:bg-amber-500
                           group-hover:text-white
                           transition-all duration-300"
                >
                    <i class="fa-brands fa-whatsapp"></i>
                </div>


                <h3 class="text-xl lg:text-2xl
                           font-bold text-stone-900 mb-3">
                    Hubungi via WhatsApp
                </h3>

                <p class="text-stone-500 text-sm leading-relaxed
                          max-w-sm mx-auto mb-6">
                    Ingin bertanya atau melakukan pemesanan?
                    Tim kami siap membantu memberikan informasi
                    yang Anda butuhkan.
                </p>


                <!-- Number -->
                <div class="inline-flex items-center gap-2
                            bg-stone-50
                            px-4 py-2 rounded-full
                            mb-6">
                    <i class="fa-solid fa-phone text-amber-500 text-xs"></i>

                    <span class="text-sm font-semibold text-stone-700">
                        +62 878-7030-6031
                    </span>
                </div>


                <!-- Button -->
                <a
                    href="https://wa.me/6287870306031?text=Halo%20Catering%20Nusantara,%20saya%20ingin%20bertanya%20tentang%20pemesanan."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center
                           gap-2 w-full
                           bg-amber-600
                           hover:bg-amber-500
                           text-white
                           font-semibold text-sm
                           px-6 py-3.5
                           rounded-xl
                           transition duration-300"
                >
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    Mulai Percakapan
                    <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
                </a>

            </div>


            <!-- INSTAGRAM -->
            <div
                class="group relative bg-white rounded-2xl
                       border border-stone-200
                       p-8 lg:p-10
                       shadow-sm
                       hover:shadow-xl hover:-translate-y-2
                       transition-all duration-300
                       text-center overflow-hidden"
            >

                <!-- Top Accent -->
                <div
                    class="absolute top-0 left-0 right-0 h-1
                           bg-gradient-to-r from-amber-400
                           via-amber-500 to-amber-600
                           scale-x-0 group-hover:scale-x-100
                           transition-transform duration-300 origin-left"
                ></div>


                <!-- Icon -->
                <div
                    class="w-16 h-16 mx-auto mb-6
                           rounded-2xl
                           bg-amber-100 text-amber-600
                           flex items-center justify-center
                           text-2xl
                           group-hover:bg-amber-500
                           group-hover:text-white
                           transition-all duration-300"
                >
                    <i class="fa-brands fa-instagram"></i>
                </div>


                <h3 class="text-xl lg:text-2xl
                           font-bold text-stone-900 mb-3">
                    Ikuti Instagram Kami
                </h3>

                <p class="text-stone-500 text-sm leading-relaxed
                          max-w-sm mx-auto mb-6">
                    Temukan berbagai inspirasi hidangan,
                    informasi terbaru, dan momen di balik
                    Catering Nusantara melalui Instagram kami.
                </p>


                <!-- Instagram Username -->
                <div class="inline-flex items-center gap-2
                            bg-stone-50
                            px-4 py-2 rounded-full
                            mb-6">

                    <i class="fa-brands fa-instagram text-amber-500 text-sm"></i>

                    <span class="text-sm font-semibold text-stone-700">
                        @cateringnusantara_bogor
                    </span>

                </div>


                <!-- Button -->
                <a
                    href="https://www.instagram.com/cateringnusantara_bogor/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center
                           gap-2 w-full
                           bg-amber-600
                           hover:bg-amber-500
                           text-white
                           font-semibold text-sm
                           px-6 py-3.5
                           rounded-xl
                           transition duration-300"
                >
                    <i class="fa-brands fa-instagram text-lg"></i>
                    Kunjungi Instagram
                    <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
                </a>

            </div>

        </div>


        <!-- BOTTOM MESSAGE -->
        <div class="text-center mt-14 lg:mt-16">

            <div class="inline-flex items-center gap-3
                        text-stone-400 text-sm">

                <i class="fa-solid fa-heart text-amber-500"></i>

                <span>
                    Kami siap membantu mewujudkan hidangan
                    terbaik untuk momen spesial Anda.
                </span>

            </div>

        </div>

    </div>

</section>

@endsection