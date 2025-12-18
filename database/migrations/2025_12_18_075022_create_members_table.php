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
        Schema::create('members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_user')->constrained('users');
            $table->string('nis');
            $table->string('nama');
            $table->string('kelas');
            $table->string('foto');
            $table->foreignUuid('id_game')->constrained('games');
            $table->foreignUuid('id_role_game')->constrained('game_roles');
            $table->string('ign');
            $table->string('id_account_game');
            $table->enum('roles', ['active', 'inactive'])->default('active');
            $table->date('joined_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
