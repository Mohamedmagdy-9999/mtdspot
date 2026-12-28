<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A notification with a user_id is for that customer only; empty means everyone. Safe to run again. */
class AddUserToNotifications extends Migration
{
    public function up()
    {
        // The table is really named this way
        if (Schema::hasTable('notificatins') && !Schema::hasColumn('notificatins', 'user_id')) {
            Schema::table('notificatins', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->index();
            });
        }
    }

    public function down()
    {
        // Dropping the column would show private messages to everyone
    }
}
