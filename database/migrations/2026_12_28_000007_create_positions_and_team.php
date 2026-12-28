<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Team positions, their page permissions and the team member fields on admins.
 * Safe to run on an existing database: it only adds what is missing.
 * Existing admins keep is_team = false, so they keep full access.
 */
class CreatePositionsAndTeam extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('positions')) {
            Schema::create('positions', function (Blueprint $table) {
                $table->id();
                $table->string('name_ar');
                $table->string('name_en');
                $table->text('permissions')->nullable();
                $table->timestamps();
            });
        }

        $columns = [
            'image' => function (Blueprint $table) { $table->string('image')->nullable(); },
            'phone' => function (Blueprint $table) { $table->string('phone', 30)->nullable(); },
            'position_id' => function (Blueprint $table) { $table->unsignedBigInteger('position_id')->nullable(); },
            'gender' => function (Blueprint $table) { $table->string('gender', 10)->nullable(); },
            'salary' => function (Blueprint $table) { $table->decimal('salary', 12, 2)->nullable(); },
            'is_team' => function (Blueprint $table) { $table->boolean('is_team')->default(false); },
        ];

        foreach ($columns as $column => $definition) {
            if (!Schema::hasColumn('admins', $column)) {
                Schema::table('admins', $definition);
            }
        }
    }

    public function down()
    {
        // Team accounts would become full admins without is_team, so the columns are kept
    }
}
