<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameColumnsInProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE products CHANGE COLUMN is_featured is_package TINYINT(1) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products CHANGE COLUMN is_best_sell is_combo TINYINT(1) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products CHANGE COLUMN is_new_product stock_out INT NOT NULL DEFAULT 0");
    }

    public function down()
    {
        DB::statement("ALTER TABLE products CHANGE COLUMN is_package is_featured TINYINT(1) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products CHANGE COLUMN is_combo is_best_sell TINYINT(1) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products CHANGE COLUMN stock_out is_new_product INT NOT NULL DEFAULT 0");
    }
}
