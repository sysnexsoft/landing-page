<?php

use App\Product;
use App\ProductPackage;
use Illuminate\Database\Seeder;

class ProductPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $product = Product::where('name', 'like', '%mango%')->first();

        if (!$product) {
            $product = Product::first();
        }

        if (!$product) {
            return;
        }

        ProductPackage::updateOrCreate(
            ['product_id' => $product->id, 'name' => '1KG Mango'],
            [
                'price' => 0,
                'sale_price' => null,
                'out_qty' => 5,
                'status' => true,
            ]
        );

        ProductPackage::updateOrCreate(
            ['product_id' => $product->id, 'name' => '3KG Mango'],
            [
                'price' => 0,
                'sale_price' => null,
                'out_qty' => 15,
                'status' => true,
            ]
        );
    }
}
