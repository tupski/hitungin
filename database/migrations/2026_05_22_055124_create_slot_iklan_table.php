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
        Schema::create('slot_iklan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->enum('posisi', ['header', 'sidebar', 'dalam_artikel', 'bawah_hasil', 'footer']);
            $table->text('kode');
            $table->boolean('aktif')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slot_iklan');
    }
};
