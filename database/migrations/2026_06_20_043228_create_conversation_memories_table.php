<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('conversation_memories', function (Blueprint $table) {
            $table->id();
            $table->string('conversation_id')->index();
            $table->unsignedBigInteger('message_id')->nullable()->index();
            $table->text('memory_text');
            $table->string('category')->index();
            $table->timestamps();

            // Foreign key to messages
            $table->foreign('message_id')
                ->references('id')
                ->on('messages')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_memories');
    }
};
