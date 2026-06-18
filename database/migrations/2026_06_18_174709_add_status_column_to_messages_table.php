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
        Schema::table('messages', function (Blueprint $table) {
            $table->string('status')->default('sent')->after('is_seen');
        });

        // Backfill existing message status values
        \Illuminate\Support\Facades\DB::table('messages')
            ->where('is_seen', true)
            ->orWhere('is_read', true)
            ->update(['status' => 'seen']);

        \Illuminate\Support\Facades\DB::table('messages')
            ->where('is_delivered', true)
            ->where('is_seen', false)
            ->where('is_read', false)
            ->update(['status' => 'delivered']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
