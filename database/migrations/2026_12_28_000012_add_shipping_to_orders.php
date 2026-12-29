<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The delivery cost charged on an order, kept apart from the items total. Safe to run again. */
class AddShippingToOrders extends Migration
{
    public function up()
    {
        if (Schema::hasTable('user_purchases') && !Schema::hasColumn('user_purchases', 'shipping_price')) {
            Schema::table('user_purchases', function (Blueprint $table) {
                $table->decimal('shipping_price', 10, 2)->default(0);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('user_purchases', 'shipping_price')) {
            Schema::table('user_purchases', function (Blueprint $table) {
                $table->dropColumn('shipping_price');
            });
        }
    }
}
