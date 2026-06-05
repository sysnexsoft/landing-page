<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "--- ORDER PRODUCTS ---\n";
$orderProducts = DB::table('order_products')->get();
foreach ($orderProducts as $op) {
    echo "ID: " . $op->id . " | Order ID: " . $op->order_id . " | Product ID: " . $op->product_id . " | Created At: " . ($op->created_at ?? 'NULL') . " | Updated At: " . ($op->updated_at ?? 'NULL') . "\n";
}

echo "--- ORDERS ---\n";
$orders = DB::table('orders')->get();
foreach ($orders as $order) {
    echo "ID: " . $order->id . " | Invoice ID: " . $order->invoice_id . " | Created At: " . ($order->created_at ?? 'NULL') . " | Updated At: " . ($order->updated_at ?? 'NULL') . "\n";
}
