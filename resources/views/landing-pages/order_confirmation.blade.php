<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation #{{ $order->invoice_id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Inter', sans-serif;
        }

        .glass-card{
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .gradient-bg{
            background:
                radial-gradient(circle at top left, rgba(99,102,241,0.20), transparent 30%),
                radial-gradient(circle at bottom right, rgba(59,130,246,0.20), transparent 30%),
                linear-gradient(135deg,#f8fafc 0%,#eef2ff 50%,#f8fafc 100%);
        }

        .shine{
            position: relative;
            overflow: hidden;
        }

        .shine::before{
            content:'';
            position:absolute;
            top:0;
            left:-120%;
            width:80%;
            height:100%;
            background:linear-gradient(
                90deg,
                transparent,
                rgba(255,255,255,0.5),
                transparent
            );
            transform: skewX(-25deg);
            animation: shine 4s infinite;
        }

        @keyframes shine{
            100%{
                left:140%;
            }
        }
    </style>
</head>
<body class="gradient-bg flex items-center justify-center p-3 md:p-4">

<div class="w-full max-w-5xl max-h-[100vh] mx-auto mb-4">

    <!-- Main Card -->
    <div class="glass-card rounded-[28px] shadow-2xl border border-white/60 overflow-hidden flex flex-col">

        <!-- Header -->
        <div class="relative bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 px-6 md:px-10 py-8 md:py-10 text-white flex-shrink-0">

            <div class="absolute top-0 right-0 w-60 h-60 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-44 h-44 bg-cyan-300/20 rounded-full blur-3xl"></div>

            <div class="relative z-10 text-center">

                <div class="w-20 h-20 mx-auto rounded-full bg-white/20 border border-white/30 flex items-center justify-center shadow-xl shine">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2.5">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold mt-5">
                    Order Confirmed
                </h1>

                <p class="mt-2 text-sm md:text-base text-blue-100 max-w-xl mx-auto">
                    Thank you
                    <span class="font-bold text-white">
                        {{ $order->customer_name }}
                    </span>
                    for your purchase
                </p>

                <div class="mt-5 inline-flex items-center gap-3 bg-white/15 border border-white/20 rounded-2xl px-5 py-3">
                    <span class="text-xs uppercase tracking-[3px] text-blue-100">
                        Invoice
                    </span>

                    <span class="text-xl font-extrabold">
                        #{{ $order->invoice_id }}
                    </span>
                </div>

            </div>

        </div>

        <!-- Scrollable Body -->
        <div class="flex-1 overflow-y-auto p-4 md:p-6">

            <!-- Customer Info -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-5">

                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Customer</p>
                    <h3 class="font-bold text-slate-800">
                        {{ $order->customer_name }}
                    </h3>
                </div>

                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Phone</p>
                    <h3 class="font-bold text-slate-800">
                        {{ $order->customer_phone }}
                    </h3>
                </div>

                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Payment</p>
                    <h3 class="font-bold text-slate-800">
                        Cash On Delivery
                    </h3>
                </div>

            </div>

            <!-- Product Table -->
            <div class="overflow-hidden rounded-3xl border border-slate-200">

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-slate-900 text-white sticky top-0">
                        <tr>

                            <th class="px-4 py-4 text-left text-sm font-semibold">
                                Product
                            </th>

                            <th class="px-4 py-4 text-center text-sm font-semibold w-[100px]">
                                Quantity
                            </th>

                            <th class="px-4 py-4 text-right text-sm font-semibold w-[140px]">
                                Price
                            </th>

                        </tr>
                        </thead>

                        <tbody class="bg-white">

                        @foreach($order->get_products as $item)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                <!-- PRODUCT -->
                                <td class="px-4 py-4">
                                    <div class="flex items-start gap-3">
                                        {{-- Product Image --}}
                                        <div class="w-14 h-14 rounded-2xl overflow-hidden bg-slate-100 flex-shrink-0">
                                            <img src="{{ asset($item->get_product->get_thumb->file_url) }}"
                                                alt="{{ $item->get_product->name }}"
                                                class="w-full h-full object-cover"
                                            >
                                        </div>
                                        @php
                                            $variants = (array) $item->variants;
                                        @endphp
                                        {{-- Product Info --}}
                                        <div class="flex-1">
                                            <h3 class="font-bold text-slate-800 leading-tight">
                                                {{ $item->get_product->name }} @if(!empty($variants['package_name'] ?? null))
                                                    - <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-semibold border border-indigo-100">{{ $variants['package_name'] }}</span>
                                                @endif
                                            </h3>
                                            {{-- Variant --}}

                                            @if(!empty($variants))
                                                <div class="flex flex-wrap gap-2 mt-2">

                                                        @if($variants['type'] == 'combo')
                                                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-100 capitalize">{{ $variants['type'] }}</span>
                                                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-100 capitalize">{{ $variants['amount'] .' '. $variants['unit']}}</span>
                                                        @elseif($variants['type'] == 'package')
                                                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-100 capitalize">{{ $variants['type'] }}</span>
                                                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-100 capitalize">{{ $variants['amount'] .' '. $variants['unit']}}</span>
                                                        @else
                                                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-100 capitalize">{{ $variants['amount'] .' '. $variants['unit']}}</span>
                                                        @endif

                                                </div>
                                            @endif

                                        </div>

                                    </div>

                                </td>

                                <!-- QTY -->
                                <td class="px-4 py-4 text-center">

                                    <div class="inline-flex items-center justify-center min-w-[42px] h-[42px] px-3 rounded-xl bg-slate-100 font-bold text-slate-700 text-sm">
                                        @if($variants['type'] == 'combo')
                                           {{ $variants['amount'] .' '. $variants['unit']}}
                                        @elseif($variants['type'] == 'package')
                                            {{ $variants['amount'] .' '. $variants['unit']}}
                                        @else
                                            {{ $variants['amount'] .' '. $variants['unit']}}
                                        @endif
                                    </div>

                                </td>

                                <!-- PRICE -->
                                <td class="px-4 py-4 text-right">

                                    <div class="font-extrabold text-slate-900 text-sm md:text-base">
                                        ৳ {{ number_format($item->price, 2) }}
                                    </div>

                                    <div class="text-xs text-slate-500 mt-1">
                                        Total:
                                        ৳ {{ number_format($item->price * $item->qty, 2) }}
                                    </div>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- Totals -->
            <div class="mt-5 flex justify-end">

                <div class="w-full md:w-[360px] space-y-3">

                    <div class="flex items-center justify-between bg-slate-50 rounded-2xl px-5 py-4">
                        <span class="text-slate-600 text-sm">
                            Sub Total
                        </span>

                        <span class="font-bold text-slate-900">
                            ৳ {{ number_format($order->sub_total, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between bg-slate-50 rounded-2xl px-5 py-4">
                        <span class="text-slate-600 text-sm">
                            Delivery
                        </span>

                        <span class="font-bold text-slate-900">
                            ৳ {{ number_format($order->shipping_cost, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between bg-gradient-to-r from-indigo-600 to-blue-600 rounded-3xl px-6 py-5 shadow-xl">

                        <div>
                            <p class="text-blue-100 text-xs">
                                Grand Total
                            </p>

                            <h3 class="text-white text-2xl font-extrabold mt-1">
                                ৳ {{ number_format($order->total, 2) }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center border border-white/20">
                            💳
                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="mt-6 pt-5 border-t border-slate-200 text-center">

                <p class="text-slate-500 text-sm">
                    Confirmation sent to
                    <span class="font-bold text-slate-800">
                        {{ $order->customer_phone }}
                    </span>
                </p>

                <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-3">

                    <a href="{{url()->previous()}}"
                       class="px-6 py-3 rounded-2xl bg-slate-900 text-white font-semibold hover:scale-105 transition duration-300 shadow-lg text-sm">
                        Continue Shopping
                    </a>

                    <a href="tel:{{ $order->customer_phone }}"
                       class="px-6 py-3 rounded-2xl border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-50 transition text-sm">
                        Contact Support
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
