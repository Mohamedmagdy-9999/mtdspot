<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Messages between visitors and the store (chat button and Contact us form).
 * Safe to run on an existing database: it only adds what is missing.
 */
class CreateSupportChats extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('support_chats')) {
            Schema::create('support_chats', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                // Identifies a visitor who is not signed in (kept in their encrypted cookie)
                $table->string('token', 64)->nullable()->unique();
                $table->string('name')->nullable();
                $table->string('contact')->nullable();
                $table->unsignedInteger('admin_unread')->default(0);
                $table->unsignedInteger('user_unread')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('support_messages')) {
            Schema::create('support_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('support_chat_id')->index();
                $table->boolean('from_admin')->default(false);
                $table->string('admin_name')->nullable();
                $table->text('body')->nullable();
                $table->string('image')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_chats');
    }
}
