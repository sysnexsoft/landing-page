@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        # Landing Pages Showcase Home Page

        ```blade
        <section class="min-h-screen bg-stone-50 py-16">

            {{-- HERO --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">

                <div class="inline-flex items-center gap-2 bg-amber-100 text-amber-700 px-5 py-2 rounded-full text-sm font-bold mb-5">
                    🚀 Premium Fruit Landing Pages
                </div>

                <h1 class="text-4xl md:text-6xl font-black text-stone-900 leading-tight">
                    Choose Your <span class="text-amber-500">Perfect</span>
                    Landing Page
                </h1>

                <p class="max-w-2xl mx-auto mt-5 text-stone-600 text-lg leading-8">
                    সুন্দর এবং মোবাইল রেসপন্সিভ landing page collection।
                    Preview দেখুন, পছন্দ করুন এবং অর্ডার করুন।
                </p>

            </div>


            {{-- LANDING PAGE GRID --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                    {{-- CARD 1 --}}
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 group">

                        <div class="relative overflow-hidden">

                            <img src="{{ asset('landing-page/previews/landing-1.jpg') }}"
                                 alt="Landing Page 1"
                                 class="w-full h-[240px] object-cover group-hover:scale-105 transition duration-500">

                            <div class="absolute top-3 left-3 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                                BEST SELLER
                            </div>

                        </div>

                        <div class="p-5">

                            <h3 class="text-2xl font-black text-stone-900 mb-2">
                                Mango Landing Page
                            </h3>

                            <p class="text-stone-500 text-sm leading-6 mb-5">
                                Premium mango selling landing page with modern UI,
                                mobile responsive design and order system.
                            </p>

                            <div class="flex items-center justify-between gap-3">

                                <a href="{{ url('/landing-page-1') }}"
                                   target="_blank"
                                   class="flex-1 text-center border border-stone-200 hover:border-amber-400 hover:text-amber-600 font-bold py-3 rounded-2xl transition">
                                    Live Preview
                                </a>

                                <a href="https://wa.me/8801XXXXXXXXX"
                                   target="_blank"
                                   class="flex-1 text-center bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-2xl transition">
                                    Order Now
                                </a>

                            </div>

                        </div>

                    </div>


                    {{-- CARD 2 --}}
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 group">

                        <div class="relative overflow-hidden">

                            <img src="{{ asset('landing-page/previews/landing-2.jpg') }}"
                                 alt="Landing Page 2"
                                 class="w-full h-[240px] object-cover group-hover:scale-105 transition duration-500">

                            <div class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                                NEW
                            </div>

                        </div>

                        <div class="p-5">

                            <h3 class="text-2xl font-black text-stone-900 mb-2">
                                Lychee Landing Page
                            </h3>

                            <p class="text-stone-500 text-sm leading-6 mb-5">
                                সুন্দর lychee product showcase layout with modern design,
                                gallery and checkout section.
                            </p>

                            <div class="flex items-center justify-between gap-3">

                                <a href="{{ url('/landing-page-2') }}"
                                   target="_blank"
                                   class="flex-1 text-center border border-stone-200 hover:border-amber-400 hover:text-amber-600 font-bold py-3 rounded-2xl transition">
                                    Live Preview
                                </a>

                                <a href="https://wa.me/8801XXXXXXXXX"
                                   target="_blank"
                                   class="flex-1 text-center bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-2xl transition">
                                    Order Now
                                </a>

                            </div>

                        </div>

                    </div>


                    {{-- CARD 3 --}}
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 group">

                        <div class="relative overflow-hidden">

                            <img src="{{ asset('landing-page/previews/landing-3.jpg') }}"
                                 alt="Landing Page 3"
                                 class="w-full h-[240px] object-cover group-hover:scale-105 transition duration-500">

                            <div class="absolute top-3 left-3 bg-purple-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                                PREMIUM
                            </div>

                        </div>

                        <div class="p-5">

                            <h3 class="text-2xl font-black text-stone-900 mb-2">
                                Organic Fruit Landing
                            </h3>

                            <p class="text-stone-500 text-sm leading-6 mb-5">
                                Premium organic fruit landing page with elegant sections,
                                testimonials and order flow.
                            </p>

                            <div class="flex items-center justify-between gap-3">

                                <a href="{{ url('/landing-page-3') }}"
                                   target="_blank"
                                   class="flex-1 text-center border border-stone-200 hover:border-amber-400 hover:text-amber-600 font-bold py-3 rounded-2xl transition">
                                    Live Preview
                                </a>

                                <a href="https://wa.me/8801XXXXXXXXX"
                                   target="_blank"
                                   class="flex-1 text-center bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-2xl transition">
                                    Order Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
