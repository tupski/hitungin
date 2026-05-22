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
        Schema::create('kalkulator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_kalkulator')->onDelete('cascade');
            $table->string('nama', 150);
            $table->string('slug', 150)->unique();
            $table->string('deskripsi_singkat', 300);
            $table->text('deskripsi');
            $table->json('schema_input');
            $table->string('meta_title', 60)->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->boolean('unggulan')->default(false);
            $table->boolean('aktif')->default(false);
            $table->integer('urutan')->default(0);
            $table->timestamps();

            // Indexes
            $table->index('kategori_id');
            $table->index('aktif');
            $table->index('unggulan');
            $table->index('urutan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kalkulator');
    }
};
