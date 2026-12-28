<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Safe to run on an existing database: it only adds what is missing.
 */
class AddReviewsAndMissingProductColumns extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('expert_reviews')) {
            Schema::create('expert_reviews', function (Blueprint $table) {
                $table->id();
                $table->string('image');
                $table->string('title_ar');
                $table->string('title_en');
                $table->text('description_ar');
                $table->text('description_en');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('comments', 'show_on_home')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->boolean('show_on_home')->default(false);
            });
        }

        $columns = [
            'code', 'discount', 'expire_date', 'stock', 'color_family', 'light_bulb_type', 'main_material',
            'note', 'manufacturer_txt', 'package_content_ar', 'product_measures', 'product_weight',
            'short_description', 'short_description_ar',
            'image_link_1', 'image_link_2', 'image_link_3', 'image_link_4',
        ];

        foreach ($columns as $column) {
            if (!Schema::hasColumn('products', $column)) {
                Schema::table('products', function (Blueprint $table) use ($column) {
                    $table->text($column)->nullable();
                });
            }
        }
    }

    public function down()
    {
        // Product columns are kept on purpose: they may have existed before this migration.
        Schema::dropIfExists('expert_reviews');

        if (Schema::hasColumn('comments', 'show_on_home')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->dropColumn('show_on_home');
            });
        }
    }
}
