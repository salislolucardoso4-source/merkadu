<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductChatsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('product_chats')) {
            Schema::create('product_chats', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('product_id')->nullable()->index();
                $table->text('last_message')->nullable();
                $table->timestamp('last_message_at')->nullable()->index();
                $table->unsignedInteger('unread_admin')->default(0);
                $table->unsignedInteger('unread_user')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('product_chat_messages')) {
            Schema::create('product_chat_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('chat_id')->index();
                $table->string('sender_type', 20); // 'user' or 'admin'
                $table->unsignedBigInteger('sender_id');
                $table->unsignedBigInteger('product_id')->nullable();
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('product_chat_messages');
        Schema::dropIfExists('product_chats');
    }
}
