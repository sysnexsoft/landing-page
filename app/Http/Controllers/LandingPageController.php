<?php

namespace App\Http\Controllers;

use Cart;
use App\Admin;
use App\AbandonedCart;
use App\DeviceTrack;
use App\IpAddress;
use App\LandingCategory;
use App\LandingPage;
use App\LandingTheme;
use App\Order;
use App\OrderProduct;
use App\Product;
use App\ProductPackage;
use App\ProductVariant;
use App\ShippingMethod;
use App\User;
use App\Coupon;
use App\CouponUser;
use App\OrderNote;
use App\OrderAssign;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class LandingPageController extends Controller
{
    // INDEX PAGE
    public function index()
    {
        $pages = LandingPage::with('theme')->orderBy('id', 'DESC')->get();
        return view('backEnd.admin.landing-pages.index', compact('pages'));
    }

    // CREATE PAGE
    public function create()
    {
        $themes = LandingTheme::orderBy('title')->get();
        $products = Product::orderBy('name')->where('status', true)->get();
        $categories = LandingCategory::orderBy('title')->with('themes')->where('status', true)->get();

        return view('backEnd.admin.landing-pages.create', compact('themes', 'products', 'categories'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'theme_id' => 'required|integer',
        ]);
        $page = LandingPage::create($request->all());

        // return redirect()->route('admin.landing.pages.index')->with('success', 'Page Created Successfully');
        return redirect()->route('admin.landing.pages.customize', $page->slug)->with('success', 'Page Created Successfully');
    }

    // EDIT PAGE
    public function edit($id)
    {
        $page = LandingPage::findOrFail($id);
        $products = Product::orderBy('name')->get();
        $categories = LandingCategory::with('themes')->orderBy('title')->get();
        // Determine active category tab
        $activeCategoryId = $page->theme ? $page->theme->category_id : $categories->first()->id;

        return view('backEnd.admin.landing-pages.edit', compact('page', 'products', 'categories', 'activeCategoryId'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $page = LandingPage::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'theme_id' => 'required|integer',
        ]);

        $data = $page->theme_id != $request->theme_id ? ['style' => null, 'content' => null] : [];
        $page->update(array_merge($request->all(), $data));

        return redirect()->route('admin.landing.pages.customize', $page->slug)->with('success', 'Page Updated Successfully');
    }

    // DELETE
    public function delete($id)
    {
        LandingPage::where('id', $id)->delete();

        return back()->with('success', 'Page Deleted Successfully');
    }

    // CUSTOMIZE
    public function customize($slug)
    {
        $landingPage = LandingPage::where('slug', $slug)->firstOrFail();
        // Ensure the Blade file exists
        $this->createTemplate($landingPage->theme);

        $enableEdit = true;
        $landingTheme = $landingPage->theme;
        $products = Product::with('get_thumb', 'get_gallery_images', 'get_variants', 'productPackages', 'productCombos.product')->whereIn('id', $landingPage->product_ids)->get();
        $shippingCost  = ShippingMethod::select('amount', 'type', 'id')->get();

        return view('landing-pages.' . $landingPage->theme->slug, compact('landingPage', 'landingTheme', 'enableEdit', 'products', 'shippingCost'));
    }

    // THEME PREVIEW
    public function preview($slug)
    {
        $shippingCost = ShippingMethod::select('amount', 'type', 'id')->get();
        $landingTheme = LandingTheme::where('slug', $slug)->firstOrFail();
        $landingPage = new LandingPage([
            'id' => 0,
            'slug' => $landingTheme->slug,
            'content' => '{}',
            'style' => '{}',
            'product_ids' => [],
        ]);
        $landingPage->setRelation('theme', $landingTheme);
        $enableEdit = true;
        $products = collect();
        // Ensure the Blade file exists
        $this->createTemplate($landingTheme);
        return view('landing-pages.' . $landingTheme->slug, compact('shippingCost', 'landingTheme', 'landingPage', 'enableEdit', 'products'));
    }


    public function indexCategory()
    {
        $categories = LandingCategory::latest()->get();

        return view('backEnd.admin.landing-pages.landing-category', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:landing_categories,title',
            'status' => 'required',
        ]);

        LandingCategory::create($request->all());

        return redirect()->back()->with('success', 'Category Created Successfully');
    }

    public function updateCategory(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:landing_categories,title,' . $request->id,
            'status' => 'required',
        ]);

        $category = LandingCategory::find($request->id);

        $category->update($request->all());

        return redirect()->back()->with('success', 'Category Updated Successfully');
    }

    public function destroyCategory($id)
    {
        LandingCategory::where('id', $id)->delete();

        return back()->with('success', 'Page Deleted Successfully');
    }

    /**______________________________________________________________________________________________
     *_______________________________________________________________________________________________
     * Theme
     *_______________________________________________________________________________________________
     *_______________________________________________________________________________________________
     */
    public function indexTheme()
    {
        $themes = LandingTheme::with('category')->latest()->get();
        $categories = LandingCategory::where('status', 1)->get();

        return view('backEnd.admin.landing-pages.landing-theme', compact('themes', 'categories'));
    }

    public function storeTheme(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:landing_themes,title',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image_id = null;

        if ($request->hasFile('image')) {
            // Example: Resize to 600x400 (or whatever you want)
            $image_id = uploadFile($request->file('image'), 600, 400);
        }

        $theme = LandingTheme::create([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'image' => $image_id,
        ]);
        // File Create
        $this->createTemplate($theme);

        return back()->with('success', 'Theme Created Successfully');
    }

    public function updateTheme(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:landing_themes,title,' . $request->id,
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $theme = LandingTheme::findOrFail($request->id);

        $image_id = $theme->image; // keep old image

        if ($request->hasFile('image')) {
            // upload new file
            $image_id = uploadFile($request->file('image'), 600, 400);
        }

        $theme->update([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'image' => $image_id,
        ]);
        // File Create
        $this->createTemplate($theme);

        return back()->with('success', 'Theme Updated Successfully');
    }

    public function destroyTheme($id)
    {
        $theme = LandingTheme::withCount('pages')->findOrFail($id);

        if ($theme->pages_count > 0) {
            return back()->with('error', 'This theme is used by one or more landing pages, so it cannot be deleted.');
        }

        $theme->delete();

        return back()->with('success', 'Theme Deleted Successfully');
    }

    private function createTemplate(LandingTheme $theme)
    {

        $themeViewPath = resource_path('views/landing-pages/' . $theme->slug . '.blade.php');
        if (! file_exists($themeViewPath)) {
            $defaultContent = <<<BLADE
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Landing Page - {$theme->title}</title>
                <link rel="stylesheet" href="{{ asset('landing-page/{$theme->slug}/css/style.css') }}">
            </head>
            <body>
                <div class="container">
                    <h1><strong>Theme Name:</strong> {$theme->title}</h1>
                </div>
            </body>
            </html>
            BLADE;

            // Ensure directory exists
            if (! is_dir(dirname($themeViewPath))) {
                mkdir(dirname($themeViewPath), 0755, true);
            }
            // Create the file
            file_put_contents($themeViewPath, $defaultContent);
        }

        // Public Path folder Create
        $publicFolder = public_path('landing-page/' . $theme->slug);
        if (! is_dir($publicFolder)) {
            mkdir($publicFolder, 0755, true);
        }
    }

    /**______________________________________________________________________________________________
     *_______________________________________________________________________________________________
     * CONTENT SAVE
     *_______________________________________________________________________________________________
     *_______________________________________________________________________________________________
     */
    public function save(Request $request, $id)
    {
        try {
            $landingPage = LandingPage::findOrFail($id);

            $currentContent = json_decode($landingPage->content ?? '{}', true);
            $currentStyle = json_decode($landingPage->style ?? '{}', true);

            // ensure content is array
            if (!is_array($currentContent)) {
                $currentContent = [];
            }

            // ONLY UPDATE VIDEO URL IF EXISTS
            if ($request->has('content.video_url')) {

                $videoUrl = $request->input('content.video_url');

                // OPTIONAL: sanitize youtube URL
                if ($videoUrl && !str_contains($videoUrl, 'youtube.com/embed/')) {

                    // convert watch?v= to embed
                    if (str_contains($videoUrl, 'watch?v=')) {
                        parse_str(parse_url($videoUrl, PHP_URL_QUERY), $query);
                        $videoId = $query['v'] ?? null;

                        if ($videoId) {
                            $videoUrl = "https://www.youtube.com/embed/" . $videoId;
                        }
                    }

                    // youtu.be short link
                    if (str_contains($videoUrl, 'youtu.be/')) {
                        $videoId = trim(last(explode('/', $videoUrl)));
                        $videoUrl = "https://www.youtube.com/embed/" . $videoId;
                    }
                }

                $currentContent['video_url'] = $videoUrl;
            }

            // merge other content safely (optional)
            if ($request->has('content')) {
                $filteredContent = $request->content;
                unset($filteredContent['video_url']); // already handled above

                $currentContent = array_merge($currentContent, $filteredContent);
            }

            // style merge safe
            if ($request->has('style')) {
                $currentStyle = array_merge($currentStyle, $request->style);
            }

            // section status
            if ($request->has('section_status')) {
                $currentContent['section_status'] = $request->section_status;
            }

            $landingPage->update([
                'content' => json_encode($currentContent, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                'style' => json_encode($currentStyle, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Saved successfully!',
                'video_url' => $currentContent['video_url'] ?? null
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $landingPage = LandingPage::findOrFail($id);
            $landingPage->delete();
            return redirect()->back()->with('success', 'Landing page deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete landing page: ' . $e->getMessage());
        }
    }

    public function uploadImage(Request $request)
    {
        try {
            $image = $request->file('image');
            $imageId = $request->image_id;

            $destinationPath = 'uploads/landing-page/images';
            $absolutePath = public_path($destinationPath);
            $filename = 'lp-' . $imageId . '-' . time() . '.' . $image->getClientOriginalExtension();

            $image->move($absolutePath, $filename);

            $publicUrl = asset($destinationPath . '/' . $filename);

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully!',
                'path' => $publicUrl,
            ]);
        } catch (\Exception $e) {
            // Log::error('Image Upload failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function uploadGalleryImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);
        $landingPage = LandingPage::find($request->landing_page_id);
        $content = json_decode($landingPage->content ?? '{}', true);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('uploads/landing-page/images', $imageName);
            $content[$request->image_key] = 'uploads/landing-page/images/' . $imageName;
        }
        $content[$request->title_key] = $request->image_title;
        $landingPage->content = json_encode($content);
        $landingPage->save();
        return response()->json([
            'status' => true,
            'image_url' => asset($content[$request->image_key])
        ]);
    }
    /**______________________________________________________________________________________________
     *_______________________________________________________________________________________________
     * FRONTEND SITE
     *_______________________________________________________________________________________________
     *_______________________________________________________________________________________________
     */

    /**
     * Display landing page
     */
    public function homePage($slug)
    {
        $landingPage = LandingPage::where('slug', $slug)->firstOrFail();
        $landingTheme = $landingPage->theme;
        $products = Product::with('get_thumb', 'get_gallery_images', 'get_variants', 'productPackages')->whereIn('id', $landingPage->product_ids)->get();

        $shippingCost  = ShippingMethod::select('amount', 'type', 'id')->get();
        return view('landing-pages.' . $landingPage->theme->slug, compact('landingPage', 'landingTheme', 'products', 'shippingCost'));
    }
    public function cartJson()
    {
        return \Cart::getContent()
            ->sortBy('id')   // or created_at if available
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'type' => $item->attributes->type ?? 'product',
                    'amount' => $item->attributes->amount ?? 1,
                    'unit' => $item->attributes->unit ?? 1,
                    'image' => get_media($item->associatedModel->thumb),
                ];
            })
            ->values();
    }
    public function addToCart(Request $request)
    {
        $quantity = (int) ($request->qty ?? 1);
        $product  = Product::findOrFail($request->id);

        $price = $product->sale_price > 0
            ? $product->sale_price
            : ($product->regular_price ?? $product->price ?? 0);

        $cartKey = 'product_' . $product->id;

        /* =========================
           DEFAULT ATTRIBUTES
        ========================= */
        if ($product->is_combo == 1) {
            $attributes = [
                'type' => 'combo',
                'product_name' => $product->name,
                'package_id' => '',
                'package_name' => '',
                'label' => $product->name,
                'unit' => $product->unit_name,
                'amount' => $product->productCombos()->sum('out_qty') ?? 1,
            ];
        }
        /* =========================
           PACKAGE HANDLING
        ========================= */ elseif ($request->filled('package_id')) {
            $package = ProductPackage::where('id', $request->package_id)
                ->where('product_id', $product->id)
                ->where('status', true)
                ->first();

            if ($package) {
                $price = $package->sale_price > 0 ? $package->sale_price : $package->price;
                $cartKey = 'product_' . $product->id . '_pkg_' . $package->id;
                $attributes = [
                    'type' => 'package',
                    'product_name' => $product->name,
                    'package_id' => $package->id,
                    'package_name' => $package->name,
                    'label' => $product->name . ' - ' . $package->name,
                    'unit' => $product->unit_name,
                    'amount' => ($request->qty * $package->out_qty) ?? 1,
                ];
            }
        } else {
            $attributes = [
                'type' => '',
                'product_name' => $product->name,
                'package_id' => '',
                'package_name' => '',
                'unit' => $product->unit_name,
                'label' => $product->name,
                'amount' => $request->qty ?? 1,
            ];
        }

        /* =========================
           CHECK EXISTING ITEM
        ========================= */
        $existingItem = \Cart::get($cartKey);
        if ($existingItem) {
            \Cart::update($cartKey, [
                'price' => (float) $price,
                'quantity' => [
                    'relative' => false,
                    'value' => $quantity,
                ],
                'attributes' => $attributes,
            ]);
        } else {

            \Cart::add([
                'id' => $cartKey,
                'name' => $attributes['label'] ?? $product->name,
                'price' => (float) $price,
                'quantity' => $quantity,
                'attributes' => $attributes,
                'associatedModel' => $product,
            ]);
        }

        return response()->json([
            'success' => true,
            'cart_id' => $cartKey,
            'type' => $attributes['type'],
            'package_name' => $attributes['package_name'] ?? null,
            'message' => 'Add To Cart updated successfully',
        ]);
    }
    public function removeFromCart(Request $request)
    {
        Cart::remove($request->id);

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart',
            'cart_count' => Cart::getContent()->count(),
        ]);
    }
    public function updateCartQuantity(Request $request)
    {
        $cartItem = Cart::get($request->id);

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ]);
        }

        $quantity = max(1, (int) $request->qty);

        $attributes = $cartItem->attributes->toArray();

        /* =========================
           PACKAGE
        ========================= */
        if (($attributes['type'] ?? '') == 'package') {
            $package = ProductPackage::where('id', $attributes['package_id'])
                ->where('status', true)
                ->first();
            $outQty = (float) ($package->out_qty ?? 1);
            $totalUnit = $outQty * $quantity;
            $attributes['amount'] = $totalUnit;
            $attributes['label'] = $attributes['product_name'] . ' - ' . $totalUnit . ' ' . strtoupper($attributes['unit']);
        }

        /* =========================
   COMBO
========================= */ elseif (($attributes['type'] ?? '') == 'combo') {

            // current per item qty
            $oldQty = max(1, (int) $cartItem->quantity);

            $currentAmount = (float) ($attributes['amount'] ?? 1);

            $perUnit = $currentAmount / $oldQty;

            $totalUnit = $perUnit * $quantity;

            $attributes['amount'] = $totalUnit;

            $attributes['label'] =
                $attributes['product_name'] .
                ' - ' .
                $totalUnit .
                ' ' .
                strtoupper($attributes['unit']);
        }

        /* =========================
           NORMAL PRODUCT
        ========================= */ else {

            $oldQty = max(1, (int) $cartItem->quantity);

            $currentAmount = (float) ($attributes['amount'] ?? 1);

            $perUnit = $currentAmount / $oldQty;

            $totalUnit = $perUnit * $quantity;

            $attributes['amount'] = $totalUnit;

            $attributes['label'] =
                $attributes['product_name'] .
                ' - ' .
                $totalUnit .
                ' ' .
                strtoupper($attributes['unit']);
        }

        /* =========================
           UPDATE CART
        ========================= */
        Cart::update($request->id, [
            'quantity' => [
                'relative' => false,
                'value' => $quantity,
            ],
            'attributes' => $attributes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Quantity updated',
            'cart_count' => Cart::getContent()->count(),
        ]);
    }
    private function getDeviceInfo(): array
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

        // Detect Browser
        $browser = 'Unknown Browser';
        $browserArray = [
            '/msie/i' => 'Internet Explorer',
            '/trident/i' => 'Internet Explorer',
            '/firefox/i' => 'Firefox',
            '/chrome/i' => 'Chrome',
            '/safari/i' => 'Safari',
            '/opera/i' => 'Opera',
            '/edg/i' => 'Edge',
        ];
        foreach ($browserArray as $regex => $name) {
            if (preg_match($regex, $userAgent)) {
                $browser = $name;
                break;
            }
        }

        // Detect OS / Platform
        $platform = 'Unknown OS';
        $osArray = [
            '/windows nt 10/i' => 'Windows 10',
            '/windows nt 6.3/i' => 'Windows 8.1',
            '/windows nt 6.2/i' => 'Windows 8',
            '/windows nt 6.1/i' => 'Windows 7',
            '/windows nt 6.0/i' => 'Windows Vista',
            '/windows nt 5.1/i' => 'Windows XP',
            '/macintosh|mac os x/i' => 'Mac OS X',
            '/android/i' => 'Android',
            '/iphone/i' => 'iOS',
            '/linux/i' => 'Linux',
        ];
        foreach ($osArray as $regex => $name) {
            if (preg_match($regex, $userAgent)) {
                $platform = $name;
                break;
            }
        }

        // Detect device type
        $deviceType = 'Desktop';
        if (preg_match('/mobile/i', $userAgent)) {
            $deviceType = 'Mobile';
        } elseif (preg_match('/tablet|ipad/i', $userAgent)) {
            $deviceType = 'Tablet';
        }

        // Return array
        return [
            'device_type' => $deviceType,
            'device_name' => $platform . ' - ' . $browser,
        ];
    }
    private function generateUniqueDeviceId()
    {
        do {
            $deviceId = Str::random(16);
            $exists = DeviceTrack::where('device_id', $deviceId)->exists();
        } while ($exists);

        return $deviceId;
    }
    public function placeOrder(Request $request)
    {
        $url = session('landing_url');
        $query = parse_url($url, PHP_URL_QUERY);
        parse_str($query, $params);
        $source = strtolower($params['utm_source'] ?? '');
        if (in_array($source, ['fb', 'facebook'])) {
            $platform = 'Facebook';
        } elseif (in_array($source, ['ig', 'instagram'])) {
            $platform = 'Instagram';
        } elseif (in_array($source, ['tt', 'tiktok'])) {
            $platform = 'TikTok';
        } elseif (in_array($source, ['yt', 'youtube'])) {
            $platform = 'YouTube';
        } elseif (in_array($source, ['google', 'adwords'])) {
            $platform = 'Google';
        } else {
            $platform = 'Direct';
        }

        $cartItems = \Cart::getContent();
        if ($cartItems->count() == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ]);
        }

        DB::beginTransaction();
        try {
            $customer = User::firstOrCreate(
                ['phone' => $request->customer_phone],
                [
                    'name' => $request->customer_name,
                    'address' => $request->customer_address,
                    'password' => Hash::make($request->customer_phone),
                ]
            );

            // ORDER CREATE
            $order = Order::create([
                'invoice_id'     => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id'    => $customer->id,
                'customer_name'    => $customer->name,
                'customer_phone'    => $customer->phone,
                'customer_address'    => $customer->address,
                'order_date'     => now(),
                'status'         => 6,
                'source'         => 'lp',
                'ads_source'         => $platform ?? '',
                'ads_details'         => $params ?? '',
                'ip_address'     => $request->ip(),
                'sub_total'      => 0,
                'shipping_method'  => $request->shipping_method,
                'shipping_cost'  => $request->shipping_cost,
                'total'          => 0,
            ]);

            $subtotal = 0;
            $totalKg  = 0;
            $products = [];

            //  CART LOOP
            foreach ($cartItems as $item) {
                $product = Product::find($item->associatedModel->id);
                if (!$product) continue;
                $qty = $item->quantity;
                $kgPerUnit = $item->attributes->amount ?? 1;
                $lineKg    = $kgPerUnit * $qty;
                $lineTotal = $item->price * $qty;
                $subtotal += $lineTotal;
                $totalKg  += $lineKg;
                $type = $item->attributes->type ?? 'normal';
                /*if ($type == 'package') {
                    $packageId = $item->attributes->package_id ?? null;
                    if ($packageId) {
                        $package = ProductPackage::find($packageId);
                        if ($package) {
                            $product->decrement('stock', $qty * $package->out_qty);
                        }
                    }
                } elseif ($type == 'combo') {
                    $comboItems = $product->productCombos()->get();
                    foreach ($comboItems as $comboItem) {
                        if ($comboItem->product) {
                            $comboItem->product->decrement('stock', $qty);
                        }
                    }
                    $product->decrement('stock', $qty);
                } else {
                    $product->decrement('stock', $qty);
                }*/

                // ORDER ITEM SAVE
                OrderProduct::create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'product_sku' => $product->sku,
                    'qty'         => $qty,
                    'price'       => $item->price,
                    'variants'    => [
                        'type'         => $item->attributes->type ?? null,
                        'product_name'   => $item->attributes->product_name ?? null,
                        'package_id' => $item->attributes->package_id ?? null,
                        'package_name' => $item->attributes->package_name ?? null,
                        'label' => $item->attributes->label ?? null,
                        'unit' => $item->attributes->unit ?? null,
                        'amount' => $item->attributes->amount ?? null,
                    ],
                ]);

                $products[] = [
                    'name' => $item->attributes->label ?? $product->name,
                    'qty'  => $qty,
                    'amount'   => $lineKg,
                    'type' => $type,
                ];
            }

            // DELIVERY RULE
//            $delivery = ($totalKg >= 10) ? 0 : 80;
            $delivery = $request->shipping_cost;
            $grandTotal = $subtotal + $delivery;

            // UPDATE ORDER
            $order->update([
                'sub_total'     => $subtotal,
                'total'         => $grandTotal,
                'due'           => $grandTotal,
            ]);

            // CLEAR CART
            \Cart::clear();
            session()->forget('landing_url');

            // DELETE ABANDONED CART
            if (session()->has('abandoned_cart_id')) {
                AbandonedCart::where('id', session('abandoned_cart_id'))->delete();
                session()->forget('abandoned_cart_id');
            }
            DB::commit();
            return response()->json([
                'success'   => true,
                'order_id'  => $order->invoice_id,
                'total'     => $grandTotal,
                'delivery'  => $delivery,
                'items'     => $products
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    /*public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => ['required', 'string', 'regex:/^[a-zA-Z\s]+$/'],
            'customer_phone' => ['required', 'digits:11'],
            'customer_address' => ['required', 'string', 'min:10'], // min 10 characters
        ], [
            'customer_name.required' => 'আপনার পুরো নাম লিখুন।',
            'customer_name.regex' => 'নামে শুধুমাত্র অক্ষর এবং স্পেস ব্যবহার করা যাবে।',
            'customer_phone.required' => 'আপনার মোবাইল নাম্বার লিখুন।',
            'customer_phone.digits' => 'মোবাইল নাম্বার অবশ্যই ঠিক ১১ সংখ্যার হতে হবে।',
            'customer_address.required' => 'আপনার ঠিকানা লিখুন।',
            'customer_address.min' => 'ঠিকানাটি কমপক্ষে ১০ অক্ষরের হতে হবে।',
        ]);
        $appliedCoupon = session('applied_coupon');
        // ip address
        $ip_address = IpAddress::where('ip_address', $request->ip())->first();
        if ($ip_address) {
            if ($ip_address->status == 0) {
                return redirect()->route('home')->with('error', 'You are blocked');
            } elseif ($ip_address->status == 1) {
                $ip_address->increment('total_order');
            }
        } else {
            IpAddress::create([
                'ip_address' => $request->ip(),
                'total_order' => 1,
                'status' => 1,
            ]);
        }

        // check user block or not
        $user = User::where('phone', $request->customer_phone)->first();
        if ($user) {
            if ($user->status == 0) {
                return redirect()->route('home')->with('error', 'You are blocked');
            }
        }
        $deviceId = request()->cookie('device_id');
        if (! $deviceId) {
            $deviceId = $this->generateUniqueDeviceId();
            cookie()->queue('device_id', $deviceId, 60 * 24 * 365);
        }

        $deviceInfo = $this->getDeviceInfo();
        $device_track = DeviceTrack::firstOrCreate(
            ['device_id' => $deviceId],
            [
                'user_id' => $user->id ?? null,
                'device_type' => $deviceInfo['device_type'],
                'device_name' => $deviceInfo['device_name'],
                'status' => 1, // explicitly active for new devices
            ]
        );
        if ($user && $device_track->user_id !== $user->id) {
            $device_track->update(['user_id' => $user->id]);
        }
        if ($device_track->status == 0) {
            return redirect()->route('home')->with('error', 'You browser are blocked by admin. Please contact with admin for blocked');
        }

        if ($appliedCoupon && $user) {
            $coupon = Coupon::where('code', $appliedCoupon['code'])->first();
            if ($coupon) {
                $couponUser = CouponUser::firstOrCreate(
                    [
                        'coupon_id' => $coupon->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'used_count' => 0,
                    ]
                );
                if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
                    return redirect()->route('home')->with('error', 'Coupon global usage limit exceeded');
                }
                if ($coupon->per_user_limit !== null && $couponUser->used_count >= $coupon->per_user_limit) {
                    return redirect()->route('home')->with('error', 'You have already used this coupon maximum time');
                }
                $couponUser->increment('used_count');
                $coupon->increment('used_count');
            }
        }

        $carts = \Cart::getContent();
        if ($carts->count() > 0) {
            // create customer account
            $check_cus = User::where('phone', $request->customer_phone)->first();
            if ($check_cus) {
                $customer_id = $check_cus;
            } else {
                $customer_id = User::create([
                    'name' => $request->customer_name,
                    'phone' => $request->customer_phone,
                    'address' => $request->customer_address,
                    'password' => Hash::make($request->customer_phone),
                ]);
            }

            $shippingCost = optional(ShippingMethod::find($request->shipping_method))->amount ?? 0;
            $coupon_discount = $request->coupon_discount ?? 0;
            $subtotal = \Cart::getSubTotal();
            $total = ($subtotal + $shippingCost) - $coupon_discount;

            $order_input = array_merge($request->all(), [
                'invoice_id' => invoice_generate(),
                'theme_id' => activeTheme()->id,
                'order_date' => Carbon::now()->toDateString(),
                'customer_id' => $customer_id->id,
                'payment_method' => $request->payment_method,
                'shipping_method' => $request->shipping_method,
                'shipping_cost' => $shippingCost,
                'sub_total' => $subtotal,
                'total' => $total,
                'status' => 1,
                'source' => 'lp',
                'ip_address' => $request->ip(),
                'due' => $total,
                'coupon_code' => $appliedCoupon['code'] ?? null,
                'coupon_discount' => $coupon_discount,
                'coupon_applied_on' => $appliedCoupon['applied_on'] ?? null,
            ]);
            $order = Order::create($order_input);

            // add product into order product table
            foreach ($carts as $item) {
                $quantity = $item->quantity;
                $attributes = $item->attributes[0] ?? null;
                $product = Product::find($item->associatedModel->id);
                $packageId = $item->attributes['package_id'] ?? null;
                $variant_name = null;
                $purchase_price = null;

                if ($product && $product->has_variant == 1 && $attributes) {
                    $product_attr = ProductVariant::with('items')->where('sku', $item->id)->where('variant', $attributes)->first();
                    $purchase_price = $product_attr->purchase_price ?? $product->purchase_price;

                    if ($product_attr) {
                        $variant_name = $product_attr->items->map(fn($it) => $it->name)->implode(', ');
                        $product_attr->decrement('stock', $quantity);
                        $product->decrement('stock', $quantity);
                    }
                } elseif ($product) {
                    if ($packageId) {
                        $package = ProductPackage::where('id', $packageId)
                            ->where('product_id', $product->id)
                            ->where('status', true)
                            ->first();

                        if ($package) {
                            $product->decrement('stock', $quantity * $package->out_qty);
                        } else {
                            $product->decrement('stock', $quantity);
                        }
                    } elseif ($product->is_package == 1) {
                        // Legacy fallback for old package columns if they still exist in runtime schema.
                        $product->decrement('stock', $quantity * ($product->package_qty ?? 1));
                    } elseif ($product->is_combo == 1) {
                        $comboItems = $product->productCombos()->get();
                        foreach ($comboItems as $comboItem) {
                            if ($comboItem->product) {
                                $comboItem->product->decrement('stock', $quantity);
                            }
                        }
                        $product->decrement('stock', $quantity);
                    } else {
                        $product->decrement('stock', $quantity);
                    }
                    $purchase_price = $product->purchase_price;
                }

                $products[] = [
                    'product_id' => $product->id ?? $item->associatedModel->id,
                    'product_sku' => $item->id,
                    'qty' => $quantity,
                    'price' => $item->price,
                    'variant_name' => $variant_name,
                ];
                $product_discount = 0;
                if ($appliedCoupon && $appliedCoupon['applied_on'] === 'product') {
                    $affected = collect($appliedCoupon['affected_products']);
                    $match = $affected->firstWhere('product_id', $product->id ?? $item->associatedModel->id);
                    if ($match) {
                        $product_discount = $match['discount'] ?? 0;
                    }
                }

                OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id ?? $item->associatedModel->id,
                    'product_sku' => $item->id,
                    'qty' => $quantity,
                    'price' => $item->price,
                    'purchase_price' => $purchase_price,
                    'attributes' => $attributes,
                ]);
            }

            // abandoned cart delete
            if (session()->has('abandoned_cart_id')) {
                // update abandoned cart
                $abandoned = AbandonedCart::where('id', session()->get('abandoned_cart_id'))->first();
                $abandoned->delete();
                session()->forget('abandoned_cart_id');
            }

            // assign employee
            $b = Admin::with('get_order_assign')->where('is_order_assign', 1)->where('status', 1)->get();
            // dd($b);
            if ($b->count() > 0) {
                $a = $b->min('get_order_assign');
                // dd($a);
                if ($a->isNotEmpty()) {
                    $b = $a->pluck('employee_id')->toArray();
                    $assign = OrderAssign::create([
                        'order_id' => $order->id,
                        'employee_id' => $b[array_rand($b)],
                    ]);
                } else {
                    $i = $b->random()->id;
                    OrderAssign::create([
                        'order_id' => $order->id,
                        'employee_id' => $i,
                    ]);
                }
            }

            // customer note
            if ($request->customer_note) {
                OrderNote::create([
                    'order_id' => $order->id,
                    'note' => $request->customer_note,
                    'user_id' => $customer_id->id,
                    'user_type' => 'customer',
                ]);
            }

            $old_data = array_merge($order_input, [
                'products' => $products,
            ]);

            $order_history = [
                'order_id' => $order->id,
                'user_type' => 'Customer',
                'activity_type' => 1,
                'created_by' => $customer_id->id,
                'text' => strtr(config('order_activities.new_order'), [
                    '{user_name}' => $customer_id->name,
                ]),
                'comment' => null,
                'old_order' => $old_data,
            ];
            order_activities($order_history);

            // clear the cart
            \Cart::clear();

            return redirect()->route('order.confirmation', ['order' => $order->invoice_id])->with('success', 'Order Placed Successfully!');
        } else {
            return redirect()->route('home')->with('error', 'Please Select Products');
        }
    }*/

    public function orderConfirmation($order)
    {
        // Retrieve the order with its products
        $order = Order::with('get_products')->where('invoice_id', $order)->firstOrFail();

        return view('landing-pages.order_confirmation', compact('order'));
    }

    public function abandonedCart(Request $request)
    {
        $carts = \Cart::getContent();

        if ($carts->isEmpty()) {
            return response()->json([
                'message' => 'Empty'
            ], 200);
        }

        $data = $request->input('data', []);

        $phone = $data['phone'] ?? null;

        if (!$phone) {
            return response()->json([
                'status' => 'error',
                'message' => 'Phone required'
            ], 422);
        }

        $subtotal = 0;
        $totalKg  = 0;
        $items = [];

        foreach ($carts as $item) {

            $product = $item->associatedModel;

            if (!$product) continue;

            $qty = $item->quantity;

            $kgPerUnit = $item->attributes->amount ?? 1;

            $lineKg = $kgPerUnit * $qty;

            $lineTotal = $item->price * $qty;

            $subtotal += $lineTotal;

            $totalKg += $lineKg;

            $items[] = [
                'product_id' => $product->id,
                'qty' => $qty,
                'price' => $item->price,
                'sku' => $item->id,

                'attributes' => [
                    'type' => $item->attributes->type ?? null,
                    'product_name' => $item->attributes->product_name ?? null,
                    'package_id' => $item->attributes->package_id ?? null,
                    'package_name' => $item->attributes->package_name ?? null,
                    'label' => $item->attributes->label ?? null,
                    'unit' => $item->attributes->unit ?? null,
                    'amount' => $item->attributes->amount ?? null,
                ],
            ];
        }

        $shipping = $data['shipping_cost'] ?? 0;

        $input = [
            'customer_name'    => $data['name'] ?? null,
            'customer_phone'   => $phone,
            'customer_address' => $data['address'] ?? null,
            'shipping_cost'    => $shipping,
            'subtotal'         => $subtotal,
            'total'            => $subtotal + $shipping,
            'note'             => $data['note'] ?? null,
            'abandoned_item'   => $items,
        ];

        /* =========================
           UPDATE OR CREATE
        ========================= */

        $abandonedId = session('abandoned_cart_id');

        if ($abandonedId) {

            $abandoned = AbandonedCart::find($abandonedId);

            if ($abandoned) {

                $abandoned->update($input);

            } else {

                $abandoned = AbandonedCart::create($input);

                session([
                    'abandoned_cart_id' => $abandoned->id
                ]);
            }

        } else {

            $abandoned = AbandonedCart::create($input);

            session([
                'abandoned_cart_id' => $abandoned->id
            ]);
        }

        return response()->json([
            'status' => 'success',
            'id'     => $abandoned->id,
            'total'  => $input['total']
        ]);
    }

    /**
     * Get product attributes (AJAX)
     */
    public function getAttributes(Request $request)
    {
        $productId = $request->product_id;
        $selectedItemIds = $request->attribute_item_id;

        if (! $productId || ! $selectedItemIds || ! is_array($selectedItemIds)) {
            return response()->json([
                'success' => 400,
                'message' => 'Invalid request data.',
            ]);
        }

        $product = Product::with([
            'get_variants.items.attribute',
            'get_variants.items.attribute_item',
            'get_variants.items.item_image',
        ])->find($productId);

        if (! $product) {
            return response()->json([
                'success' => 404,
                'message' => 'Product not found.',
            ]);
        }

        $variantKey = implode('-', $selectedItemIds);
        $matchedVariant = $product->get_variants->firstWhere('variant', $variantKey);

        if (! $matchedVariant) {
            return response()->json([
                'success' => 404,
                'message' => 'Variant not found for selected attributes.',
            ]);
        }

        return response()->json([
            'success' => 200,
            'message' => 'Variant found successfully.',
            'data' => [
                'sku' => $matchedVariant->sku,
                'regular_price' => $matchedVariant->regular_price,
                'sale_price' => $matchedVariant->sale_price,
                'stock' => $matchedVariant->stock,
                'variant_key' => $matchedVariant->variant,
                'selected_ids' => $selectedItemIds,
                'variant_items' => $matchedVariant->items->map(function ($item) {
                    return [
                        'attribute_item' => $item->attribute_item->name ?? null,
                    ];
                }),
            ],
        ]);
    }

    /**
     * Generate invoice ID
     */
    private function generateInvoiceId()
    {
        return 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }
}
