<?php

namespace App\Http\Controllers;

use App\Product;
use App\ProductPackage;
use Illuminate\Http\Request;

class ProductPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['productPackages' => function ($packageQuery) use ($request) {
                $packageQuery->orderBy('id', 'asc');

                if ($request->filled('status')) {
                    $packageQuery->where('status', $request->status);
                }
            }])
            ->whereHas('productPackages');

        if ($request->filled('product_id')) {
            $query->where('id', $request->product_id);
        }

        if ($request->filled('status')) {
            $query->whereHas('productPackages', function ($packageQuery) use ($request) {
                $packageQuery->where('status', $request->status);
            });
        }

        $data = $query->orderBy('id', 'desc')->paginate(20);
        // dd($data);
        $products = Product::where('status', 1)->orderBy('name')->get();

        return view('backEnd.admin.product-packages.index', compact('data', 'products'));
    }

    public function create()
    {
        $products = Product::where('status', 1)->orderBy('name')->get();

        return view('backEnd.admin.product-packages.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name.*' => 'required|string|max:255',
            'price.*' => 'required|numeric|min:0',
            'sale_price.*' => 'nullable|numeric|min:0',
            'out_qty.*' => 'nullable|integer|min:1',
            'status.*' => 'nullable|boolean',
        ]);

        $productId = $request->product_id;

        $names = $request->input('name', []);
        $prices = $request->input('price', []);
        $salePrices = $request->input('sale_price', []);
        $qtyFactors = $request->input('out_qty', []);
        $statuses = $request->input('status', []);

        foreach ($names as $i => $name) {
            if (trim($name) === '') {
                continue;
            }

            ProductPackage::create([
                'product_id' => $productId,
                'name' => $name,
                'price' => isset($prices[$i]) ? $prices[$i] : 0,
                'sale_price' => $salePrices[$i] ?? null,
                'out_qty' => isset($qtyFactors[$i]) ? $qtyFactors[$i] : 1,
                'status' => isset($statuses[$i]) ? $statuses[$i] : true,
            ]);
        }

        // Set product flag using Eloquent to trigger timestamps
        $product = Product::find($productId);
        if ($product) {
            $product->is_package = 1;
            $product->save();
        }

        return redirect()->route('admin.package.index')->with('success', 'Product packages saved successfully.');
    }

    public function edit($id)
    {
        $products = Product::where('status', 1)->orderBy('name')->get();
        
        // Check if ID is a Product ID (has packages associated)
        $packages = ProductPackage::where('product_id', $id)->orderBy('id')->get();
        
        if ($packages->isNotEmpty()) {
            $data = $packages->first();
        } else {
            // Fallback: Check if it's a specific ProductPackage ID
            $data = ProductPackage::findOrFail($id);
            $packages = ProductPackage::where('product_id', $data->product_id)->orderBy('id')->get();
        }

        return view('backEnd.admin.product-packages.edit', compact('data', 'products', 'packages'));
    }

    public function update(Request $request, $id)
    {
        // Support lookup by either package ID or product ID
        $package = ProductPackage::find($id);
        if ($package) {
            $originalProductId = $package->product_id;
        } else {
            $originalProductId = $id; // Assume it's a Product ID
        }
        
        $existingPackageIds = ProductPackage::where('product_id', $originalProductId)->pluck('id')->all();

        // Support bulk update/create for packages of a product
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'package_id.*' => 'nullable|integer|exists:product_packages,id',
            'name.*' => 'required|string|max:255',
            'price.*' => 'required|numeric|min:0',
            'sale_price.*' => 'nullable|numeric|min:0',
            'out_qty.*' => 'nullable|integer|min:1',
            'status.*' => 'nullable|boolean',
        ]);

        $productId = $request->product_id;

        $packageIds = $request->input('package_id', []);
        $names = $request->input('name', []);
        $prices = $request->input('price', []);
        $salePrices = $request->input('sale_price', []);
        $qtyFactors = $request->input('out_qty', []);
        $statuses = $request->input('status', []);
        $submittedPackageIds = [];

        foreach ($names as $i => $name) {
            if (trim($name) === '') {
                continue;
            }

            if (!empty($packageIds[$i])) {
                // update existing
                $pkg = ProductPackage::find($packageIds[$i]);
                if ($pkg) {
                    $submittedPackageIds[] = $pkg->id;
                    $pkg->update([
                        'product_id' => $productId,
                        'name' => $name,
                        'price' => $prices[$i] ?? 0,
                        'sale_price' => $salePrices[$i] ?? null,
                        'out_qty' => $qtyFactors[$i] ?? 1,
                        'status' => $statuses[$i] ?? $pkg->status,
                    ]);
                }
            } else {
                // create new
                $newPackage = ProductPackage::create([
                    'product_id' => $productId,
                    'name' => $name,
                    'price' => $prices[$i] ?? 0,
                    'sale_price' => $salePrices[$i] ?? null,
                    'out_qty' => $qtyFactors[$i] ?? 1,
                    'status' => $statuses[$i] ?? true,
                ]);

                $submittedPackageIds[] = $newPackage->id;
            }
        }

        $deletedPackageIds = array_diff($existingPackageIds, $submittedPackageIds);
        if (!empty($deletedPackageIds)) {
            ProductPackage::whereIn('id', $deletedPackageIds)->delete();
        }

        // Update product flags using Eloquent to trigger timestamps
        $hasPackagesOld = ProductPackage::where('product_id', $originalProductId)->exists();
        $oldProduct = Product::find($originalProductId);
        if ($oldProduct) {
            $oldProduct->is_package = $hasPackagesOld ? 1 : 0;
            $oldProduct->save();
        }

        $hasPackagesNew = ProductPackage::where('product_id', $productId)->exists();
        $newProduct = Product::find($productId);
        if ($newProduct) {
            $newProduct->is_package = $hasPackagesNew ? 1 : 0;
            $newProduct->save();
        }

        return redirect()->route('admin.package.index')->with('success', 'Product packages updated successfully.');
    }

    public function delete($id)
    {
        // Get product ID(s) before deleting packages
        $productIds = ProductPackage::where('product_id', $id)->orWhere('id', $id)->pluck('product_id')->unique()->all();

        // Try deleting all packages of the product first (since index passes Product ID)
        $deleted = ProductPackage::where('product_id', $id)->delete();
        
        if ($deleted === 0) {
            // Fallback: Delete single package by its ID
            $package = ProductPackage::find($id);
            if ($package) {
                $package->delete();
            }
        }

        // Update the products is_package status using Eloquent to trigger timestamps
        foreach ($productIds as $prodId) {
            $hasPackages = ProductPackage::where('product_id', $prodId)->exists();
            $product = Product::find($prodId);
            if ($product) {
                $product->is_package = $hasPackages ? 1 : 0;
                $product->save();
            }
        }

        return back()->with('success', 'Product package(s) deleted successfully.');
    }

    public function statusChange($id, $status)
    {
        $package = ProductPackage::findOrFail($id);
        $package->update(['status' => $status]);

        return back()->with('success', 'Product package status updated successfully.');
    }
}
