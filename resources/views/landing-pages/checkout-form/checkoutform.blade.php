<script src="https://cdn.tailwindcss.com"></script>
@php $primary = $theme['primary'] ?? 'amber'; @endphp

{{-- Order Form --}}
<style>
    /* ── ORDER FORM ── */
    .form-input {
        width: 100%; padding: 14px 18px;
        border: 2px solid #E7E5E4; border-radius: 12px;
        font-family: 'DM Sans', sans-serif; font-size: 15px;
        transition: all 0.3s ease; background: #FAFAF9; outline: none;
    }
    .form-input:focus { border-color: #F59E0B; background: white; box-shadow: 0 0 0 4px rgba(245,158,11,0.1); }

    /* ── STICKY MOBILE ORDER ── */
    .sticky-order {
        position: fixed; bottom: 0; left: 0; right: 0; z-index: 998;
        padding: 5px 5px;
        /*background: rgba(255,255,255,0.95);*/
        backdrop-filter: blur(12px);
        border-top: 1px solid #E7E5E4;
        display: none;
    }
    @media (max-width: 768px) { .sticky-order { display: block; } }

</style>
<section class="py-24 relative overflow-hidden" id="order" style="background: linear-gradient(160deg, #FFFBEB 0%, #FEF3C7 50%, #FFFBEB 100%);">
    <div class="absolute top-0 left-0 w-100 h-96 rounded-full opacity-20"
         style="background: radial-gradient(circle, #F59E0B, transparent); transform: translate(-50%,-50%);">
    </div>
    <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full opacity-20"
         style="background: radial-gradient(circle, #FB923C, transparent); transform: translate(50%,50%);">
    </div>
    <div class="mx-auto w-full max-w-[80rem]  relative z-10">
        {{-- Heading --}}
        <div class="text-center mb-14 reveal">
            <div class="section-label mx-auto text-center">
                {{ $theme['emoji'] ?? '🥭' }} Fresh Order
            </div>

            <h2 class="font-display text-4xl lg:text-5xl font-bold text-stone-900 mt-4 mb-4">
                Place Your
                <span class="text-{{ $primary }}-600 italic">
                    {{ $theme['highlight'] ?? 'Order' }}
                </span>
            </h2>

            <p class="text-stone-600 text-lg">
                {{ $theme['subheading'] ?? '' }}
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-2">

            {{-- LEFT --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- PRODUCTS --}}
                <div class="bg-white rounded-3xl p-3 shadow-xl shadow-amber-100">

                    <div class="flex items-center gap-3 mb-2">
                        {{--<div class="w-10 h-10 rounded-full bg-{{ $primary }}-500 text-white flex items-center justify-center font-black">
                            1
                        </div>--}}

                        <h3 class="font-display text-2xl font-bold text-stone-900">
                            {{ $theme['product_title'] ?? 'Products' }}
                        </h3>
                    </div>

                    {{-- PRODUCTS --}}
                    <div class="grid md:grid-cols-2 gap-4">

                        @foreach($products as $product)

                            @php
                                $normalPrice = $product->sale_price > 0
                                    ? $product->sale_price
                                    : $product->price;
                            @endphp

                            <div
                                class="mango-picker-card {{$product->is_package == 1 ? '' : 'cursor-pointer'}}"
                                id="card-{{ $product->id }}"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $normalPrice }}"
                                @if($product->is_package != 1)
                                onclick="toggleNormalProduct(this)"
                                @endif
                            >

                                <div class="gap-4">
                                    <div class="flex gap-3">
                                        {{-- IMAGE --}}
                                        <div class="relative">

                                            <img src="{{ asset($product->get_thumb->file_url ?? 'landing-page/landing-page-3/download (37).webp') }}"
                                                 class="w-24 h-24 rounded-2xl object-cover border border-amber-100"
                                                 alt="{{ $product->name }}"
                                            >

                                            @if($product->is_package == 1)
                                                <div class="absolute -top-2 -right-2 bg-{{ $primary }}-500 text-white text-[10px] px-2 py-1 rounded-full font-bold">
                                                    PACKAGE
                                                </div>
                                            @endif
                                            @if($product->is_combo == 1)
                                                <div class="absolute -top-2 -right-2 bg-purple-500 text-white text-[10px] px-2 py-1 rounded-full font-bold">
                                                    COMBO
                                                </div>
                                            @endif
                                        </div>

                                        {{-- CONTENT --}}
                                        <div class="flex-1">
                                            {{-- TOP --}}
                                            <div class="flex items-start justify-between gap-3">

                                                <div>
                                                    <h4 class="font-bold text-stone-900 text-lg">
                                                        {{ $product->name }}
                                                    </h4>

                                                    <p class="text-xs text-stone-500 mt-1 line-clamp-2">
                                                        {!! strip_tags($product->description) !!}
                                                    </p>
                                                </div>

                                                <div class="check-ring"></div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex-2">

                                        {{-- PACKAGE PRODUCT --}}
                                        @if($product->is_package == 1)
                                            <div class="space-y-3 mt-1">

                                                @foreach($product->productPackages as $package)

                                                    @php
                                                        $packagePrice = $package->sale_price > 0
                                                            ? $package->sale_price
                                                            : $package->price;

                                                        $packageKey = $product->id . '_' . $package->id;
                                                    @endphp

                                                    <div
                                                        class="package-option border border-stone-200 rounded-2xl p-1 transition-all duration-300"
                                                        id="package-box-{{ $packageKey }}" style="border-radius: 10px !important;"
                                                    >

                                                        {{-- TOP --}}
                                                        <div class="flex items-center justify-between gap-3">

                                                            <label class="flex items-center gap-3 cursor-pointer flex-1">

                                                                <input
                                                                    type="checkbox"
                                                                    value="{{ $package->id }}"
                                                                    data-product="{{ $product->id }}"
                                                                    data-package-name="{{ $package->name }}"
                                                                    data-package-qty="{{ $package->out_qty }}"
                                                                    data-package-price="{{ $packagePrice }}"
                                                                    onchange="selectPackage(this)"
                                                                    class="accent-amber-500 w-4 h-4"
                                                                >

                                                                <div>

                                                                    <div class="text-sm font-bold text-stone-800">
                                                                        {{ $package->name }}
                                                                    </div>

                                                                    <div class="text-[11px] text-stone-500">
                                                                        {{ $package->out_qty }} {{$product->unit_name}} Pack
                                                                    </div>

                                                                </div>

                                                            </label>

                                                            <div class="text-right">

                                                                <div class="text-sm font-black text-{{ $primary }}-600">
                                                                    ৳{{ number_format($packagePrice) }}
                                                                </div>

                                                                @if($package->sale_price > 0)
                                                                    <div class="text-[10px] line-through text-stone-400">
                                                                        ৳{{ number_format($package->price) }}
                                                                    </div>
                                                                @endif

                                                            </div>

                                                        </div>

                                                        {{-- PACKAGE QTY --}}
                                                        <div
                                                            class="hidden items-center gap-3 mt-3"
                                                            id="package-qty-{{ $product->id }}-{{ $package->id }}"
                                                        >
                                                            <span class="text-xs font-semibold text-stone-600">Qty</span>
                                                            <div class="qty-stepper">
                                                                <button
                                                                    type="button"
                                                                    class="qty-btn"
                                                                    onclick="changePackageQty(event,'{{ $product->id }}','{{ $package->id }}',-1)">
                                                                    −
                                                                </button>

                                                                <input
                                                                    type="text" readonly
                                                                    class="qty-val"
                                                                    id="package-qty-input-{{ $product->id }}-{{ $package->id }}"
                                                                    value="1"
                                                                    min="1"
                                                                    onchange="syncPackageQty('{{ $product->id }}','{{ $package->id }}')"
                                                                >

                                                                <button
                                                                    type="button"
                                                                    class="qty-btn"
                                                                    onclick="changePackageQty(event,'{{ $product->id }}','{{ $package->id }}',1)">
                                                                    +
                                                                </button>

                                                            </div>

                                                        </div>

                                                    </div>

                                                @endforeach

                                            </div>
                                        @else
                                            <div class="mt-1 space-y-3">

                                                {{-- PRICE SECTION --}}
                                                <div class="flex items-end justify-between">

                                                    <div>

                                                        <div class="text-2xl font-extrabold text-{{ $primary }}-600 leading-none">
                                                            ৳{{ number_format($normalPrice) }}

                                                            @if($product->is_combo == 1)
                                                                <span class="text-xs font-normal text-stone-400">/ {{ $product->productCombos()->sum('out_qty') }} {{ $product->unit_name }}</span>
                                                            @else
                                                                <span class="text-xs font-normal text-stone-400">/ {{ $product->unit_name }}</span>
                                                            @endif
                                                        </div>

                                                        @if($product->sale_price > 0)
                                                            <div class="text-xs line-through text-stone-400 mt-1">
                                                                ৳{{ number_format($product->price) }}
                                                            </div>
                                                        @endif

                                                    </div>

                                                </div>

                                                {{-- QTY ROW --}}
                                                <div
                                                    id="qty-{{ $product->id }}"
                                                    class="qty-row hidden flex items-center justify-content-center sm:justify-start gap-3 p-1 mt-0 border border-stone-200 rounded-xl bg-stone-50"
                                                >

                                                    <span class="text-xs font-semibold text-stone-600">Quantity</span>

                                                    <div class="flex items-center border border-stone-300 rounded-lg overflow-hidden bg-white">

                                                        <button
                                                            type="button"
                                                            class="px-3 hover:bg-stone-100"
                                                            onclick="changeQty(event,'{{ $product->id }}',-1)"
                                                        >
                                                            −
                                                        </button>

                                                        <input
                                                            type="text" readonly
                                                            class="w-14 text-center outline-none text-sm"
                                                            id="qtyval-{{ $product->id }}"
                                                            value="1"
                                                            min="1"
                                                            onchange="syncQty('{{ $product->id }}')"
                                                        >

                                                        <button
                                                            type="button"
                                                            class="px-3 hover:bg-stone-100"
                                                            onclick="changeQty(event,'{{ $product->id }}',1)"
                                                        >
                                                            +
                                                        </button>

                                                    </div>

                                                    <span class="text-xs text-stone-500 hidden sm:inline">{{ $product->unit_name }}</span>

                                                </div>

                                            </div>

                                        @endif
                                    </div>


                                </div>

                            </div>

                        @endforeach

                    </div>
                </div>
            </div>

            {{-- RIGHT --}}
            <div>
                {{-- Summary --}}
                <div class="bg-white rounded-3xl p-6 mb-2 shadow-xl shadow-amber-100">

                    <div class="flex items-center gap-3 mb-6">
                       {{-- <div class="w-10 h-10 rounded-full bg-{{ $primary }}-500 text-white flex items-center justify-center font-black">
                            3
                        </div>--}}

                        <h3 class="font-display text-2xl font-bold text-stone-900">
                            Order Summary
                        </h3>
                    </div>
                    @php
                        $defaultShipping = $shippingCost->first();
                    @endphp
                    <div id="summaryFilled" class="hidden">

                        <div id="summaryRows" class="space-y-4 mb-5">
                            <div id="summaryLoader" class="space-y-3">
                                <div class="animate-pulse border border-stone-200 rounded-2xl p-4">
                                    <div class="flex justify-between items-center">
                                        <div class="space-y-2">
                                            <div class="h-4 w-32 bg-stone-200 rounded"></div>
                                            <div class="h-3 w-20 bg-stone-100 rounded"></div>
                                        </div>

                                        <div class="h-5 w-16 bg-stone-200 rounded"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-dashed border-amber-200 pt-4 space-y-3">

                            <div class="flex justify-between text-sm">
                                <span>Total Amount</span>
                                <span id="summaryTotalKg">0</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span>Sub Total</span>
                                <span id="subTotal">0</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span>Delivery</span>
                                <span id="summaryDelivery">৳80</span>
                            </div>

                            <div class="flex justify-between text-xl font-black pt-3 border-t">
                                <span>Total</span>
                                <span class="text-{{ $primary }}-600" id="summaryGrandTotal">৳0</span>
                            </div>

                        </div>
                    </div>

                    <div id="summaryEmpty" class="text-center py-10 text-stone-400">
                        <div class="text-5xl mb-4">🛒</div>
                        <p>No {{$theme['type'] ?? 'item'}} selected yet.</p>
                    </div>
                </div>
                {{-- CUSTOMER INFO --}}
                <div class="bg-white rounded-3xl p-6 md:p-8 shadow-xl shadow-amber-100 sticky top-24">
                    <div class="flex items-center gap-3 mb-3">
                        {{--<div class="w-10 h-10 rounded-full bg-{{ $primary }}-500 text-white flex items-center justify-center font-black">
                            2
                        </div>--}}

                        <h3 class="font-display text-2xl font-bold text-stone-900">
                            Customer Information
                        </h3>
                    </div>

                    <div class="mt-2">
                        <label class="block text-sm font-semibold text-stone-700 mb-2">
                            আপনার নাম *
                        </label>

                        <input
                            type="text"
                            id="customer_name"
                            class="form-input"
                            placeholder="আপনার নাম লিখুন"
                        >

                        <p id="error_name" class="text-red-500 text-xs mt-1 hidden"></p>
                    </div>

                    <div class="mt-2">
                        <label class="block text-sm font-semibold text-stone-700 mb-2">
                            মোবাইল নাম্বার *
                        </label>

                        <input
                            type="tel"
                            id="customer_phone"
                            class="form-input"
                            placeholder="01XXXXXXXXX"
                        >

                        <p id="error_phone" class="text-red-500 text-xs mt-1 hidden"></p>
                    </div>

                    <div class="mt-2">
                        <label class="block text-sm font-semibold text-stone-700 mb-2">
                            ডেলিভারির ঠিকানা *
                        </label>

                        <textarea
                            id="customer_address"
                            class="form-input h-28 resize-none"
                            placeholder="সম্পূর্ণ ঠিকানা লিখুন"></textarea>

                        <p id="error_address" class="text-red-500 text-xs mt-1 hidden"></p>
                    </div>
                    <div class="mt-2">
                        <label class="block text-sm font-semibold text-stone-700 mb-2">
                            অর্ডার নোট
                        </label>

                        <input
                            type="text"
                            id="customer_note"
                            class="form-input"
                            placeholder="বিশেষ নির্দেশনা লিখুন">
                    </div>
                    <div class="space-y-2 my-3">
                        <p class="text-sm font-semibold">ডেলিভারি</p>

                        @foreach($shippingCost as $method)

                            <label class="flex items-center justify-between border p-3 rounded-xl cursor-pointer mt-2
                                    {{ $loop->first ? 'border-amber-500 bg-amber-50' : '' }}"
                                   id="ship-label-{{ $method->id }}"
                            >
                                <div>
                                    <p class="font-medium text-sm">{{ $method->type }}</p>
                                    <p class="text-xs text-stone-500">
                                        {{ $method->amount }} ৳ delivery
                                    </p>
                                </div>

                                <input
                                    type="radio"
                                    name="shipping"
                                    value="{{ $method->id }}"
                                    data-amount="{{ $method->amount }}"
                                    onchange="updateShippingUI()"
                                    {{ $loop->first ? 'checked' : '' }}
                                >
                            </label>
                        @endforeach
                    </div>
                    {{-- BUTTONS --}}
                    <div class="mt-8 space-y-4">
                        <div class="mt-8 space-y-4">
                            <button type="button" onclick="submitOrder()" class="bg-{{ $theme['primary'] }}-500 hover:bg-{{ $theme['primary'] }}-600 w-full py-4 text-lg flex items-center justify-center gap-2 rounded-3xl text-white font-bold shadow-lg hover:scale-[1.02] transition-all duration-300">
                                🛒 Place Order {{--<span id="orderGrandTotal"></span>--}}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- FLOATING CART BUTTON -->
<div class="fixed right-4 top-1/2 -translate-y-1/2 z-50 lg:hidden">

    <button
        onclick="openCartDrawer()"
        id="mobileCartBtn"
        class="w-12 h-12 rounded-full bg-{{ $theme['primary'] }}-500 hover:bg-{{ $theme['primary'] }}-600 shadow-2xl flex items-center justify-center text-white transition-all duration-300 hover:scale-110 relative"
    >

        <!-- SHARP CART ICON -->
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-8 h-8 text-white"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2.2">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1 5h12m-9 0a1 1 0 102 0m6 0a1 1 0 102 0"/>
        </svg>

        <!-- COUNT -->
        <span
            id="mobileCartCount"
            class="absolute -top-3 -right-2 w-6 h-6 rounded-full bg-red-500 text-white text-xs font-bold flex items-center justify-center"
        >
        0
    </span>

    </button>

</div>
<!-- OVERLAY -->
<div id="cartOverlay" onclick="closeCartDrawer()" class="hidden fixed inset-0 bg-black/40 z-[9998]"></div>
<!-- MOBILE CART DRAWER -->
<div
    id="cartDrawer"
    class="fixed top-0 right-0 h-full w-[92%] max-w-md bg-white z-[9999] shadow-2xl translate-x-full transition-transform duration-300 flex flex-col lg:hidden"
>

    <!-- HEADER -->
    <div class="flex items-center justify-between p-2 border-b">

        <h3 class="text-xl font-black text-stone-800">
            🛒 Cart Summary
        </h3>

        <button
            onclick="closeCartDrawer()"
            class="w-9 h-9 rounded-full bg-stone-100 text-xl"
        >
            ✕
        </button>

    </div>

    <!-- BODY -->
    <div class="flex-1 overflow-y-auto p-4">

        <div id="mobileSummaryRows" class="space-y-3"></div>

        <div id="mobileCartEmpty"
             class="text-center py-16 text-stone-400">
            Cart empty
        </div>

    </div>

    <!-- FOOTER -->
    <div class="border-t p-2 space-y-4 bg-white">

        <div class="flex justify-between font-semibold">
            <span>Subtotal</span>
            <span id="mobileSubtotal">৳0</span>
        </div>

        <div class="flex justify-between text-2xl font-black">
            <span>Total</span>
            <span class="text-{{ $primary }}-600"
                  id="mobileGrandTotal">
                ৳0
            </span>
        </div>

        <button
            onclick="closeCartDrawer()"
            class="w-full py-2 rounded-2xl bg-{{ $primary }}-500 text-white font-bold"
        >
            Continue Shopping
        </button>

    </div>

</div>
<div id="loadingOverlay"
     class="hidden fixed inset-0 bg-black/60 z-[9999] flex items-center justify-center">

    <div class="bg-white px-8 py-6 rounded-2xl shadow-xl flex items-center gap-4">

        <div class="w-8 h-8 border-4 border-amber-500 border-t-transparent rounded-full animate-spin"></div>

        <div class="text-sm font-semibold text-stone-700">
            Processing your order...
        </div>

    </div>
</div>
<style>
    #loadingOverlay {
        backdrop-filter: blur(4px);
    }
</style>
<div id="errorModal"
     class="hidden fixed inset-0 bg-black/60 z-[9999] flex items-center justify-center">

    <div class="bg-white w-[90%] max-w-sm rounded-2xl p-6 shadow-xl text-center">

        <div class="text-4xl mb-3">⚠️</div>

        <h3 id="errorTitle" class="text-lg font-bold text-stone-800 mb-2">
            Error
        </h3>

        <p id="errorMessage" class="text-sm text-stone-600 mb-5">
            Something went wrong
        </p>

        <button onclick="closeErrorModal()"
                class="bg-{{ $primary }}-500 text-white px-5 py-2 rounded-xl font-semibold w-full">
            OK
        </button>

    </div>
</div>
<script>
    const csrf = '{{ csrf_token() }}';

    /* =========================
       GLOBAL CART STATE
    ========================= */
    let cartItems = [];

    /* =========================
       REVEAL ANIMATION
    ========================= */
    if (typeof revealObserver === 'undefined') {

        const revealEls = document.querySelectorAll('.reveal');

        window.revealObserver = new IntersectionObserver((entries) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }

            });

        }, {
            threshold: 0.1
        });

        revealEls.forEach(el => revealObserver.observe(el));
    }
    /* =========================
       MOBILE CART DRAWER
    ========================= */
    function openCartDrawer()
    {
        document.getElementById('cartDrawer')
            .classList.remove('translate-x-full');

        document.getElementById('cartOverlay')
            .classList.remove('hidden');
    }

    function closeCartDrawer()
    {
        document.getElementById('cartDrawer')
            .classList.add('translate-x-full');

        document.getElementById('cartOverlay')
            .classList.add('hidden');
    }

    function showSummaryLoader()
    {
        document.getElementById('summaryEmpty')
            .classList.add('hidden');

        document.getElementById('summaryFilled')
            .classList.remove('hidden');

        document.getElementById('summaryRows').innerHTML = `
        <div id="summaryLoader" class="space-y-3">
            <div class="animate-pulse border border-stone-200 rounded-2xl p-4">
                <div class="flex justify-between items-center">
                    <div class="space-y-2">
                        <div class="h-4 w-32 bg-stone-200 rounded"></div>
                        <div class="h-3 w-20 bg-stone-100 rounded"></div>
                    </div>

                    <div class="h-5 w-16 bg-stone-200 rounded"></div>
                </div>
            </div>
        </div>
    `;
    }

    function hideSummaryLoader()
    {
        const loader = document.getElementById('summaryLoader');

        if(loader){
            loader.remove();
        }
    }
    /* =========================
       FETCH CART
    ========================= */
    async function fetchCart()
    {
        try {
            showSummaryLoader();
            const response = await fetch("{{ route('cart.json') }}");
            cartItems = await response.json();

            hideSummaryLoader();
            refreshCartUI();

        } catch (e) {
            hideSummaryLoader();
            console.log(e);
        }
    }

    /* =========================
       REFRESH ALL UI
    ========================= */
    function refreshCartUI()
    {
        syncProductUI();
        renderSummary();
    }

    /* =========================
       SELECT NORMAL PRODUCT
    ========================= */
    function toggleNormalProduct(card)
    {
        if (
            event.target.classList.contains('qty-btn') ||
            event.target.classList.contains('qty-val')
        ) {
            return;
        }

        const productId = card.dataset.id;
        const cartId = 'product_' + productId;

        const existing = cartItems.find(i => i.id === cartId);

        if (existing) {

            removeFromCart(cartId);

            return;
        }

        addToCart(productId, 1);
    }

    /* =========================
       PACKAGE SELECT
    ========================= */
    function selectPackage(el)
    {
        event.stopPropagation();

        const productId = el.dataset.product;
        const packageId = el.value;

        const cartId =
            'product_' + productId + '_pkg_' + packageId;

        if (el.checked) {

            addToCart(productId, 1, packageId);

        } else {

            removeFromCart(cartId);

        }
    }

    /* =========================
       ADD TO CART
    ========================= */
    async function addToCart(productId, qty = 1, packageId = null)
    {
        try {

            const response = await fetch(
                "{{ route('landing.add-to-cart') }}",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf
                    },
                    body: JSON.stringify({
                        id: productId,
                        qty: qty,
                        package_id: packageId
                    })
                }
            );

            const data = await response.json();

            await fetchCart();
            toastr.success(data.message || 'Added to cart');
            if (window.innerWidth < 1024) {
                openCartDrawer();
            }

        } catch (e) {
            toastr.warning(data.message || 'Removed from cart');
            console.log(e);
        }
    }

    /* =========================
       REMOVE FROM CART
    ========================= */
    async function removeFromCart(cartId)
    {
        try {
            const response = await fetch(
                "{{ route('landing.remove-from-cart') }}",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf
                    },
                    body: JSON.stringify({
                        id: cartId
                    })
                }
            );

            const data = await response.json();
            cartItems = cartItems.filter(i => i.id !== cartId);
            refreshCartUI();
            toastr.warning(data.message || 'Removed from cart');
        } catch (e) {

            toastr.error('Something went wrong');

            console.log(e);

        }
    }

    /* =========================
       UPDATE CART QTY
    ========================= */
    async function updateCartQty(cartId, qty)
    {
        try {

            const response = await fetch(
                "{{ route('landing.update-cart-quantity') }}",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf
                    },
                    body: JSON.stringify({
                        id: cartId,
                        qty: qty
                    })
                }
            );

            const data = await response.json();
            const item = cartItems.find(i => i.id === cartId);
            if (item) {
                item.quantity = qty;
            }
            await fetchCart();
            toastr.info(data.message || 'Quantity updated');
        } catch (e) {
            toastr.error('Something went wrong');
            console.log(e);
        }
    }

    /* =========================
       NORMAL QTY
    ========================= */
    function changeQty(e, productId, delta)
    {
        e.stopPropagation();

        const cartId = 'product_' + productId;

        const item = cartItems.find(i => i.id === cartId);

        if (!item) return;

        let qty = parseInt(item.quantity || 1);

        qty += delta;

        if (qty < 1) qty = 1;

        updateCartQty(cartId, qty);
    }

    function syncQty(productId)
    {
        const input = document.getElementById(
            'qtyval-' + productId
        );

        let qty = parseInt(input.value);

        if (!qty || qty < 1) qty = 1;

        updateCartQty('product_' + productId, qty);
    }

    /* =========================
       PACKAGE QTY
    ========================= */
    function changePackageQty(
        e,
        productId,
        packageId,
        delta
    )
    {
        e.stopPropagation();

        const cartId =
            'product_' + productId + '_pkg_' + packageId;

        const item = cartItems.find(i => i.id === cartId);

        if (!item) return;

        let qty = parseInt(item.quantity || 1);

        qty += delta;

        if (qty < 1) qty = 1;

        updateCartQty(cartId, qty);
    }

    function syncPackageQty(productId, packageId)
    {
        const input = document.getElementById(
            'package-qty-input-' +
            productId +
            '-' +
            packageId
        );

        let qty = parseInt(input.value);

        if (!qty || qty < 1) qty = 1;

        updateCartQty(
            'product_' + productId + '_pkg_' + packageId,
            qty
        );
    }

    /* =========================
       MOBILE QTY
    ========================= */
    function mobileQty(cartId, delta)
    {
        const item = cartItems.find(i => i.id === cartId);

        if (!item) return;

        let qty = parseInt(item.quantity || 1);

        qty += delta;

        if (qty < 1) {

            removeFromCart(cartId);

            return;
        }

        updateCartQty(cartId, qty);
    }

    /* =========================
       SHIPPING
    ========================= */
    function getSelectedShipping()
    {
        const el = document.querySelector(
            'input[name="shipping"]:checked'
        );

        if (!el) return 0;

        return parseFloat(el.dataset.amount || 0);
    }

    function updateShippingUI()
    {
        document.querySelectorAll('label[id^="ship-label-"]').forEach(label => {

            label.classList.remove(
                'border-amber-500',
                'bg-amber-50'
            );

            label.classList.add(
                'border-stone-200'
            );
        });

        const checked = document.querySelector(
            'input[name="shipping"]:checked'
        );

        if (checked) {

            const label = document.getElementById(
                'ship-label-' + checked.value
            );

            if (label) {

                label.classList.remove(
                    'border-stone-200'
                );

                label.classList.add(
                    'border-amber-500',
                    'bg-amber-50'
                );
            }
        }
    }
    /* =========================
       SUMMARY RENDER
    ========================= */
    function renderSummary()
    {
        const rows = document.getElementById('summaryRows');
        const empty = document.getElementById('summaryEmpty');
        const filled = document.getElementById('summaryFilled');

        const mobileRows = document.getElementById(
            'mobileSummaryRows'
        );

        const mobileEmpty = document.getElementById(
            'mobileCartEmpty'
        );

        rows.innerHTML = '';
        mobileRows.innerHTML = '';

        if (!cartItems.length) {

            empty.classList.remove('hidden');
            filled.classList.add('hidden');

            mobileEmpty.classList.remove('hidden');

            document.getElementById(
                'summaryTotalKg'
            ).innerText = '0 {{$theme['mainUnit']}}';

            document.getElementById(
                'subTotal'
            ).innerText = '৳0';

            document.getElementById(
                'summaryDelivery'
            ).innerText = '৳0';

            document.getElementById(
                'summaryGrandTotal'
            ).innerText = '৳0';

            document.getElementById(
                'mobileSubtotal'
            ).innerText = '৳0';

            document.getElementById(
                'mobileGrandTotal'
            ).innerText = '৳0';

            document.getElementById(
                'mobileCartCount'
            ).innerText = '0';

            return;
        }

        empty.classList.add('hidden');
        filled.classList.remove('hidden');

        mobileEmpty.classList.add('hidden');

        let subtotal = 0;
        let totalKg = 0;

        cartItems.forEach(item => {

            console.log(item);
            const total =
                parseFloat(item.price) *
                parseInt(item.quantity);

            subtotal += total;

            const weight =
                parseFloat(item.amount || 1);

            totalKg += weight;

            let badge = '';

            if (item.type === 'package') {

                badge = `
                    <small class="text-[10px] bg-{{ $primary }}-500 text-white px-2 rounded-full ml-2">
                        PACKAGE
                    </small>
                `;
            }

            if (item.type === 'combo') {

                badge = `
                    <small class="text-[10px] bg-purple-500 text-white px-2 rounded-full ml-2">
                        COMBO
                    </small>
                `;
            }

            rows.innerHTML += `
    <div class="border border-stone-100 rounded-2xl p-4">

        <div class="flex justify-between gap-3">

            <div class="flex gap-3">

                <img
                    src="${item.image}"
                    alt="${item.name}"
                    class="w-16 h-16 rounded-xl object-cover border border-stone-200"
                >

                <div>
                    <div class="font-bold text-sm flex items-center gap-2">
                        ${item.name}
                        ${badge}
                    </div>

                    <div class="text-xs text-stone-500 mt-1">
                        ${weight} ${item.unit}
                    </div>

                    <div class="text-xs text-stone-400 mt-1">
                        Qty: ${item.quantity}
                    </div>
                </div>

            </div>

            <div class="font-black text-{{ $primary }}-600">
                ৳${total}
            </div>

        </div>

    </div>
`;

            mobileRows.innerHTML += `
    <div class="border border-stone-200 rounded-2xl p-3">

        <div class="flex justify-between gap-3">

            <div class="flex gap-3 flex-1">

                <img
                    src="${item.image}"
                    alt="${item.name}"
                    class="w-16 h-16 rounded-xl object-cover border border-stone-200 flex-shrink-0"
                >

                <div class="flex-1">

                    <div class="font-bold text-sm">
                        ${item.name}
                    </div>

                    <div class="text-xs text-stone-500 mt-1">
                        ${weight} ${item.unit}
                    </div>

                    <div class="text-{{ $primary }}-600 font-black mt-2">
                        ৳${total}
                    </div>

                </div>

            </div>

            <button
                onclick="removeFromCart('${item.id}')"
                class="text-red-500 text-sm font-bold"
            >
                ✕
            </button>

        </div>

        <div class="flex items-center gap-3 mt-4">

            <button
                onclick="mobileQty('${item.id}', -1)"
                class="w-8 h-8 rounded-lg bg-stone-100"
            >
                −
            </button>

            <span class="font-bold">
                ${item.quantity}
            </span>

            <button
                onclick="mobileQty('${item.id}', 1)"
                class="w-8 h-8 rounded-lg bg-stone-100"
            >
                +
            </button>

        </div>

    </div>
`;
        });

        let shipping = getSelectedShipping();

        const grand = subtotal + shipping;

        document.getElementById(
            'summaryTotalKg'
        ).innerText =
            totalKg + ' {{$theme['mainUnit']}}';

        document.getElementById(
            'subTotal'
        ).innerText =
            '৳' + subtotal;

        document.getElementById(
            'summaryDelivery'
        ).innerText =
            shipping === 0
                ? 'FREE 🎉'
                : '৳' + shipping;

        document.getElementById(
            'summaryGrandTotal'
        ).innerText =
            '৳' + grand;

        document.getElementById(
            'mobileSubtotal'
        ).innerText =
            '৳' + subtotal;

        document.getElementById(
            'mobileGrandTotal'
        ).innerText =
            '৳' + grand;

        document.getElementById(
            'mobileCartCount'
        ).innerText =
            cartItems.length;
    }

    /* =========================
       SYNC PRODUCT UI
    ========================= */
    function syncProductUI()
    {
        document
            .querySelectorAll('.mango-picker-card')
            .forEach(card => {
                card.classList.remove('active-card');
            });

        document
            .querySelectorAll('.qty-row')
            .forEach(row => {
                row.classList.add('hidden');
            });

        document
            .querySelectorAll(
                '.package-option input[type="checkbox"]'
            )
            .forEach(cb => {
                cb.checked = false;
            });

        document
            .querySelectorAll('div[id^="package-qty-"]')
            .forEach(qty => {
                qty.classList.add('hidden');
                qty.classList.remove('flex');
            });

        document
            .querySelectorAll('.package-option')
            .forEach(box => {
                box.classList.remove(
                    'border-amber-500',
                    'bg-amber-50'
                );
            });

        cartItems.forEach(item => {

            const id = item.id;

            if (id.includes('_pkg_')) {

                const parts = id.split('_pkg_');

                const productId =
                    parts[0].replace('product_', '');

                const packageId = parts[1];

                const checkbox = document.querySelector(
                    `input[value="${packageId}"][data-product="${productId}"]`
                );

                const qtyWrap = document.getElementById(
                    `package-qty-${productId}-${packageId}`
                );

                const qtyInput = document.getElementById(
                    `package-qty-input-${productId}-${packageId}`
                );

                const card = document.getElementById(
                    'card-' + productId
                );

                const box = document.getElementById(
                    `package-box-${productId}_${packageId}`
                );

                if (checkbox) checkbox.checked = true;

                if (qtyInput) {
                    qtyInput.value = item.quantity;
                }

                if (qtyWrap) {
                    qtyWrap.classList.remove('hidden');
                    qtyWrap.classList.add('flex');
                }

                if (card) {
                    card.classList.add('active-card');
                }

                if (box) {
                    box.classList.add(
                        'border-amber-500',
                        'bg-amber-50'
                    );
                }

            } else {

                const productId =
                    id.replace('product_', '');

                const card = document.getElementById(
                    'card-' + productId
                );

                const qtyWrap = document.getElementById(
                    'qty-' + productId
                );

                const qtyInput = document.getElementById(
                    'qtyval-' + productId
                );

                if (card) {
                    card.classList.add('active-card');
                }

                if (qtyWrap) {
                    qtyWrap.classList.remove('hidden');
                }

                if (qtyInput) {
                    qtyInput.value = item.quantity;
                }
            }
        });
    }

    /* =========================
       INIT
    ========================= */
    document.addEventListener('DOMContentLoaded', async () => {

        const first = document.querySelector(
            'input[name="shipping"]'
        );

        if (first) {
            first.checked = true;
        }

        await fetchCart();

        document
            .querySelectorAll('input[name="shipping"]')
            .forEach(el => {
                el.addEventListener('change', () => {
                    renderSummary();
                });
            });
        updateShippingUI();
    });

    /* =========================
       PHONE VALIDATION
    ========================= */
    function validatePhone(phone)
    {
        return /^01[3-9]\d{8}$/.test(phone);
    }

    /* =========================
       SUBMIT ORDER
    ========================= */
    function submitOrder()
    {
        const name =
            document.getElementById(
                'customer_name'
            ).value.trim();

        const phone =
            document.getElementById(
                'customer_phone'
            ).value.trim();

        const address =
            document.getElementById(
                'customer_address'
            ).value.trim();

        const note =
            document.getElementById(
                'customer_note'
            )?.value.trim();

        const shippingInput =
            document.querySelector(
                'input[name="shipping"]:checked'
            );

        const shipping_method =
            shippingInput
                ? shippingInput.value
                : null;

        const delivery_amount =
            shippingInput
                ? shippingInput.dataset.amount
                : 0;

        setError('customer_name');
        setError('customer_phone');
        setError('customer_address');

        let hasError = false;

        if (!name) {

            setError(
                'customer_name',
                'আপনার পুরো নাম লিখুন'
            );

            hasError = true;
        }

        if (!phone) {

            setError(
                'customer_phone',
                'মোবাইল নাম্বার লিখুন'
            );

            hasError = true;

        } else if (!validatePhone(phone)) {

            setError(
                'customer_phone',
                'সঠিক ১১ সংখ্যার বাংলাদেশি মোবাইল নাম্বার লিখুন'
            );

            hasError = true;
        }

        if (!address) {

            setError(
                'customer_address',
                'ডেলিভারির ঠিকানা লিখুন'
            );

            hasError = true;
        }

        if (hasError) return;

        showLoading();

        fetch(
            "{{ route('landing.place-order') }}",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrf
                },
                body: JSON.stringify({
                    customer_name: name,
                    customer_phone: phone,
                    customer_address: address,
                    customer_note: note,
                    shipping_method: shipping_method,
                    shipping_cost: delivery_amount,
                })
            }
        )
            .then(res => res.json())
            .then(data => {

                hideLoading();

                if (data.success) {

                    window.location.href =
                        "{{ route('order.confirmation', ':order') }}"
                            .replace(':order', data.order_id);

                } else {

                    showErrorModal(
                        data.message || "Order failed"
                    );
                }
            })
            .catch(err => {

                hideLoading();

                showErrorModal(
                    "Something went wrong. Please try again."
                );

                console.log(err);
            });
    }

    /* =========================
       LOADING
    ========================= */
    function showLoading()
    {
        document
            .getElementById('loadingOverlay')
            .classList.remove('hidden');
    }

    function hideLoading()
    {
        document
            .getElementById('loadingOverlay')
            .classList.add('hidden');
    }

    /* =========================
       ERROR MODAL
    ========================= */
    let errorModalTimer = null;

    function showErrorModal(
        message,
        title = "Validation Error"
    )
    {
        document.getElementById(
            'errorTitle'
        ).innerText = title;

        document.getElementById(
            'errorMessage'
        ).innerText = message;

        const modal =
            document.getElementById('errorModal');

        modal.classList.remove('hidden');

        if (errorModalTimer) {
            clearTimeout(errorModalTimer);
        }

        errorModalTimer = setTimeout(() => {
            closeErrorModal();
        }, 2000);
    }

    function closeErrorModal()
    {
        document
            .getElementById('errorModal')
            .classList.add('hidden');

        if (errorModalTimer) {
            clearTimeout(errorModalTimer);
            errorModalTimer = null;
        }
    }

    /* =========================
       FORM ERROR
    ========================= */
    function setError(id, message = '')
    {
        const input =
            document.getElementById(id);

        const error =
            document.getElementById(
                'error_' +
                id.split('customer_')[1]
            );

        if (message) {

            error.innerText = message;

            error.classList.remove('hidden');

            input.classList.add(
                'border-red-500',
                'focus:border-red-500',
                'focus:ring-red-500'
            );

        } else {

            error.innerText = '';

            error.classList.add('hidden');

            input.classList.remove(
                'border-red-500',
                'focus:border-red-500',
                'focus:ring-red-500'
            );
        }
    }
</script>
<script>
    /* =========================
       ABANDONED CART AUTO SAVE
       ONLY PHONE INPUT
    ========================= */

    let abandonedTimer = null;

    function autoSaveAbandonedCart()
    {
        clearTimeout(abandonedTimer);

        abandonedTimer = setTimeout(() => {

            // cart empty
            if (!cartItems || cartItems.length === 0) {
                return;
            }

            const name = document.getElementById('customer_name')?.value?.trim();

            const phone = document.getElementById('customer_phone')?.value?.trim();

            const address = document.getElementById('customer_address')?.value?.trim();

            // valid bd phone check
            if (!/^01[3-9]\d{8}$/.test(phone)) {
                return;
            }

            const shippingInput =
                document.querySelector(
                    'input[name="shipping"]:checked'
                );

            const shipping_cost = shippingInput ? shippingInput.dataset.amount : 0;

            fetch(
                "{{ route('landing.abandoned-cart') }}",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf
                    },
                    body: JSON.stringify({
                        data: {
                            name: name,
                            phone: phone,
                            address: address,
                            shipping_cost: shipping_cost
                        }
                    })
                }
            )
                .then(res => res.json())
                .then(data => {
                    console.log(
                        'Abandoned cart saved',
                        data
                    );
                })
                .catch(err => {
                    console.log(
                        'Abandoned cart failed',
                        err
                    );
                });

        }, 800);
    }

    /* =========================
       ONLY PHONE LISTENER
    ========================= */

    document.addEventListener(
        'DOMContentLoaded',
        () => {

            const phoneInput =
                document.getElementById(
                    'customer_phone'
                );

            if (!phoneInput) return;

            // typing
            phoneInput.addEventListener(
                'input',
                autoSaveAbandonedCart
            );

            // click outside
            phoneInput.addEventListener(
                'blur',
                autoSaveAbandonedCart
            );
        }
    );
</script>
<style>
    .mango-picker-card{
        border:1px solid #eee;
        border-radius:24px;
        padding:10px;
        background:#fff;
        transition:.25s;
    }

    .mango-picker-card:hover{
        border-color:#f59e0b;
        transform:translateY(-2px);
    }

    .active-card{
        border:2px solid #f59e0b;
        background:#fffaf0;
    }

    .qty-stepper{
        display:flex;
        align-items:center;
        border:1px solid #e7e5e4;
        border-radius:12px;
        overflow:hidden;
    }

    .qty-btn{
        width:34px;
        height:34px;
        background:#f5f5f4;
        border:none;
        font-size:18px;
        font-weight:bold;
    }

    .qty-val{
        width:50px;
        height:34px;
        border:none;
        text-align:center;
        outline:none;
    }

    .check-ring{
        width:18px;
        height:18px;
        border-radius:999px;
        border:2px solid #d6d3d1;
        flex-shrink:0;
    }

    .active-card .check-ring{
        background:#f59e0b;
        border-color:#f59e0b;
    }
</style>

