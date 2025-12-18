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
        Schema::create('attedances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_event')->constrained('events');
            $table->foreignUuid('id_member')->constrained('members');
            $table->enum('status', ['hadir', 'izin', 'alpa']);
            $table->text('deskripsi')->nullable();
            $table->unique(['id_event', 'id_member']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attedances');
    }
};
