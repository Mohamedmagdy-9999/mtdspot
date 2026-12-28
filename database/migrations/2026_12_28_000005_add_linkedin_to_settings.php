<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Safe to run on an existing database: it only adds what is missing.
 */
class AddLinkedinToSettings extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('settings', 'linkedin')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('linkedin')->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('settings', 'linkedin')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('linkedin');
            });
        }
    }
}
