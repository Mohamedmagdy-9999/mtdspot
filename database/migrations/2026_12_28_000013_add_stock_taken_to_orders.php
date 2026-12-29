<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStockTakenToOrders extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('user_purchases', 'stock_taken')) {
            Schema::table('user_purchases', function (Blueprint $table) {
                $table->boolean('stock_taken')->default(false);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('user_purchases', 'stock_taken')) {
            Schema::table('user_purchases', function (Blueprint $table) {
                $table->dropColumn('stock_taken');
            });
        }
    }
}
