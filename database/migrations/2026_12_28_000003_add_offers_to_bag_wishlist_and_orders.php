<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Safe to run on an existing database: it only adds what is missing.
 * Offers have their own bag and wishlist tables, so the mobile API's product bag is not touched.
 */
class AddOffersToBagWishlistAndOrders extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('cart_offers')) {
            Schema::create('cart_offers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('slider_id');
                $table->unsignedInteger('quantity')->default(1);
                $table->timestamps();
                $table->unique(['user_id', 'slider_id']);
            });
        }

        if (!Schema::hasTable('favorite_offers')) {
            Schema::create('favorite_offers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('slider_id');
                $table->timestamps();
                $table->unique(['user_id', 'slider_id']);
            });
        }

        if (!Schema::hasColumn('user_purchase_details', 'slider_id')) {
            Schema::table('user_purchase_details', function (Blueprint $table) {
                $table->unsignedBigInteger('slider_id')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('cart_offers');
        Schema::dropIfExists('favorite_offers');

        if (Schema::hasColumn('user_purchase_details', 'slider_id')) {
            Schema::table('user_purchase_details', function (Blueprint $table) {
                $table->dropColumn('slider_id');
            });
        }
    }
}
