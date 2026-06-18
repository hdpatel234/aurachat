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
        // 1. Create notes table
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->nullable(); // Single-tenant fallback, nullable
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('visibility')->default('private'); // private, team, public
            $table->timestamps();

            // Indexes
            $table->index('organization_id');
            $table->index('created_by');
            $table->index('visibility');
        });

        // 2. Create note_collaborators pivot table
        Schema::create('note_collaborators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained('notes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['note_id', 'user_id']);
        });

        // 3. Create note_versions table for snapshot tracking
        Schema::create('note_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained('notes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Editor of this version
            $table->string('title');
            $table->longText('content')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('note_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('note_versions');
        Schema::dropIfExists('note_collaborators');
        Schema::dropIfExists('notes');
    }
};
