<?php

namespace App\Http\Controllers;

use App\Product;
use App\ProductCombo;
use App\Category;
use App\Media;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ComboProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::has('productCombos');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('id', 'desc')->paginate(20);

        return view('backEnd.admin.combo-products.index', compact('data'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('category_name')->get();
        
        // Fetch products, excluding products that are already combos themselves to prevent nesting
        $products = Product::where('status', 1)
            ->doesntHave('productCombos')
            ->orderBy('name')
            ->get();

        return view('backEnd.admin.combo-products.create', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable|integer|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name',
            'sku' => 'required|string|max:255|unique:products,sku',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'required|integer|exists:products,id',
            'combo_sale_price' => 'required|array',
            'combo_discount_price' => 'required|array',
            'out_qty' => 'required|array',
            'out_qty.*' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        // Generate slug
        $slug = Str::slug($request->name);
        $duplicates = Product::where('name', $request->name)->get();
        if ($duplicates->count() > 0) {
            $slug = $slug . '-' . ($duplicates->count() + 1);
        }

        // Image upload (Intervention Image logic similar to ProductController)
        $url = null;
        $url2 = null;
        if ($request->hasFile('image')) {
            $uniq_id = uniqid();
            $destinationPath = public_path('uploads');
            $file1 = $request->file('image');
            $org_file_name1 = $file1->getClientOriginalName();
            $file_name = $uniq_id . '_800x800.' . $file1->getClientOriginalExtension();
            $file_name2 = $uniq_id . '_800x800.' . $file1->getClientOriginalExtension();

            $img = Image::make($file1->getRealPath());
            $img->resize(800, 800)->save($destinationPath . '/' . $file_name);
            $img->resize(800, 800)->save($destinationPath . '/' . $file_name2);

            $url = 'uploads/' . $file_name;
            $url2 = 'uploads/' . $file_name2;

            $user_id = Auth::guard('admin')->check() 
                ? Auth::guard('admin')->user()->id 
                : (Auth::guard('manager')->check() ? Auth::guard('manager')->user()->id : 1);

            $file_id = Media::create([
                'type' => 1,
                'file_original_name' => $org_file_name1,
                'file_url' => $url,
                'user_id' => $user_id,
            ]);

            $file_id2 = Media::create([
                'type' => 2,
                'file_original_name' => $org_file_name1,
                'file_url' => $url2,
                'user_id' => $user_id,
            ]);

            $url = $file_id->id;
            $url2 = $file_id2->id;
        }

        // Compute total regular price (sum of combo_sale_price) and total sale price (sum of combo_discount_price)
        $total_price = 0;
        foreach ($request->product_ids as $prod_id) {
            $total_price += ($request->combo_sale_price[$prod_id] ?? 0);
        }
        $total_sale_price = 0;
        foreach ($request->product_ids as $prod_id) {
            $total_sale_price += ($request->combo_discount_price[$prod_id] ?? 0);
        }

        // Create the parent combo product
        $product = Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'slug' => $slug,
            'price' => $total_price,
            'sale_price' => $total_sale_price,
            'description' => $request->description,
            'status' => $request->status,
            'thumb' => $url2,
            'image' => $url,
            'has_variant' => 0,
            'stock' => 9999, // Virtual stock
            'is_combo' => 1,
        ]);

        // Sync category in pivot table
        if ($request->filled('category_id')) {
            DB::table('category_products')->insert([
                'category_id' => $request->category_id,
                'product_id' => $product->id,
            ]);
        }

        // Create combo child items
        foreach ($request->product_ids as $prod_id) {
            ProductCombo::create([
                'parent_id' => $product->id,
                'product_id' => $prod_id,
                'sale_price' => $request->combo_sale_price[$prod_id] ?? 0,
                'discount_price' => $request->combo_discount_price[$prod_id] ?? 0,
                'out_qty' => $request->out_qty[$prod_id] ?? 1,
            ]);
        }

        return redirect()->route('admin.combo.index')->with('success', 'Combo product created successfully.');
    }

    public function edit($id)
    {
        $data = Product::with('productCombos.product')->findOrFail($id);
        
        $categories = Category::where('status', 1)->orderBy('category_name')->get();
        
        $products = Product::where('status', 1)
            ->where('id', '!=', $id)
            ->orderBy('name')
            ->get();

        $selected_category = DB::table('category_products')
            ->where('product_id', $id)
            ->value('category_id');

        return view('backEnd.admin.combo-products.edit', compact('data', 'categories', 'products', 'selected_category'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'nullable|integer|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name,' . $id,
            'sku' => 'required|string|max:255|unique:products,sku,' . $id,
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'required|integer|exists:products,id',
            'combo_sale_price' => 'required|array',
            'combo_discount_price' => 'required|array',
            'out_qty' => 'required|array',
            'out_qty.*' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        // Generate slug if name changed
        if ($product->name != $request->name) {
            $slug = Str::slug($request->name);
            $duplicates = Product::where('name', $request->name)->where('id', '!=', $id)->get();
            if ($duplicates->count() > 0) {
                $slug = $slug . '-' . ($duplicates->count() + 1);
            }
        } else {
            $slug = $product->slug;
        }

        // Image upload (Intervention Image logic similar to ProductController)
        $url = $product->image;
        $url2 = $product->thumb;
        if ($request->hasFile('image')) {
            $uniq_id = uniqid();
            $destinationPath = public_path('uploads');
            $file1 = $request->file('image');
            $org_file_name1 = $file1->getClientOriginalName();
            $file_name = $uniq_id . '_800x800.' . $file1->getClientOriginalExtension();
            $file_name2 = $uniq_id . '_800x800.' . $file1->getClientOriginalExtension();

            $img = Image::make($file1->getRealPath());
            $img->resize(800, 800)->save($destinationPath . '/' . $file_name);
            $img->resize(800, 800)->save($destinationPath . '/' . $file_name2);

            $url = 'uploads/' . $file_name;
            $url2 = 'uploads/' . $file_name2;

            $user_id = Auth::guard('admin')->check() 
                ? Auth::guard('admin')->user()->id 
                : (Auth::guard('manager')->check() ? Auth::guard('manager')->user()->id : 1);

            $file_id = Media::create([
                'type' => 1,
                'file_original_name' => $org_file_name1,
                'file_url' => $url,
                'user_id' => $user_id,
            ]);

            $file_id2 = Media::create([
                'type' => 2,
                'file_original_name' => $org_file_name1,
                'file_url' => $url2,
                'user_id' => $user_id,
            ]);

            $url = $file_id->id;
            $url2 = $file_id2->id;
        }

        // Compute total regular price (sum of combo_sale_price) and total sale price (sum of combo_discount_price)
        $total_price = 0;
        foreach ($request->product_ids as $prod_id) {
            $total_price += ($request->combo_sale_price[$prod_id] ?? 0);
        }
        $total_sale_price = 0;
        foreach ($request->product_ids as $prod_id) {
            $total_sale_price += ($request->combo_discount_price[$prod_id] ?? 0);
        }

        // Update parent combo product
        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'slug' => $slug,
            'price' => $total_price,
            'sale_price' => $total_sale_price,
            'description' => $request->description,
            'status' => $request->status,
            'thumb' => $url2,
            'image' => $url,
            'is_combo' => 1,
        ]);

        // Sync category in pivot table
        DB::table('category_products')->where('product_id', $product->id)->delete();
        if ($request->filled('category_id')) {
            DB::table('category_products')->insert([
                'category_id' => $request->category_id,
                'product_id' => $product->id,
            ]);
        }

        // Recreate combo child items
        ProductCombo::where('parent_id', $product->id)->delete();
        foreach ($request->product_ids as $prod_id) {
            ProductCombo::create([
                'parent_id' => $product->id,
                'product_id' => $prod_id,
                'sale_price' => $request->combo_sale_price[$prod_id] ?? 0,
                'discount_price' => $request->combo_discount_price[$prod_id] ?? 0,
                'out_qty' => $request->out_qty[$prod_id] ?? 1,
            ]);
        }

        return redirect()->route('admin.combo.index')->with('success', 'Combo product updated successfully.');
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete category relations and child combo products
        DB::table('category_products')->where('product_id', $product->id)->delete();
        ProductCombo::where('parent_id', $product->id)->delete();
        
        $product->delete();

        return redirect()->route('admin.combo.index')->with('success', 'Combo product deleted successfully.');
    }

    public function statusChange($id, $status)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => $status]);

        return back()->with('success', 'Combo product status updated successfully.');
    }
}
