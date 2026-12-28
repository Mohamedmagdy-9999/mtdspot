<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** What every admin account did in the panel. Safe to run again. */
class CreateTeamLogs extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('team_logs')) {
            Schema::create('team_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('admin_id')->nullable()->index();
                // Kept as text so the record still reads well after a member is deleted
                $table->string('admin_name');
                $table->boolean('is_team')->default(false);
                $table->string('action', 30)->index();
                $table->string('section', 40)->nullable()->index();
                $table->text('details')->nullable();
                $table->string('ip', 45)->nullable();
                $table->timestamps();
                $table->index('created_at');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('team_logs');
    }
}
