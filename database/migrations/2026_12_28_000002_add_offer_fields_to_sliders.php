<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Safe to run on an existing database: it only adds what is missing.
 */
class AddOfferFieldsToSliders extends Migration
{
    public function up()
    {
        $this->addMissing('sliders', [
            'name_ar' => 'string', 'name_en' => 'string', 'desc_ar' => 'text', 'desc_en' => 'text',
            'price' => 'decimal', 'discount' => 'decimal', 'expire_date' => 'dateTime',
        ]);

        if (!Schema::hasColumn('sliders', 'is_active')) {
            Schema::table('sliders', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        $this->addMissing('slider_products', ['slider_id' => 'unsignedBigInteger', 'product_id' => 'unsignedBigInteger']);
    }

    private function addMissing(string $tableName, array $columns)
    {
        foreach ($columns as $column => $type) {
            if (!Schema::hasColumn($tableName, $column)) {
                Schema::table($tableName, function (Blueprint $table) use ($column, $type) {
                    $table->{$type}($column)->nullable();
                });
            }
        }
    }

    public function down()
    {
        // Other columns are kept on purpose: they may have existed before this migration.
        Schema::table('sliders', function (Blueprint $table) {
            $table->dropColumn(['expire_date', 'is_active']);
        });
    }
}
