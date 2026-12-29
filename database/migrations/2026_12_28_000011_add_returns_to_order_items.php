<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** How many pieces of a delivered order line the customer sent back. Safe to run again. */
class AddReturnsToOrderItems extends Migration
{
    public function up()
    {
        if (Schema::hasTable('user_purchase_details') && !Schema::hasColumn('user_purchase_details', 'returned_quantity')) {
            Schema::table('user_purchase_details', function (Blueprint $table) {
                $table->unsignedInteger('returned_quantity')->default(0);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('user_purchase_details', 'returned_quantity')) {
            Schema::table('user_purchase_details', function (Blueprint $table) {
                $table->dropColumn('returned_quantity');
            });
        }
    }
}
