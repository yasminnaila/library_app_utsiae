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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul
            $table->string('author'); // Pengarang
            $table->string('publisher'); // Penerbit
            $table->year('publication_year'); // Tahun Terbit
            $table->integer('pages'); // Jumlah Halaman
            $table->enum('category', ['Fiksi', 'Non-Fiksi', 'Komik', 'Biografi', 'Teknologi', 'Sejarah', 'Sains']); // Kategori
            $table->string('isbn')->unique(); // ISBN (harus unik)
            $table->enum('status', ['Tersedia', 'Dipinjam'])->default('Tersedia'); // Status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
