<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->increments('id_buku');
            $table->string('isbn', 20)->unique();
            $table->unsignedInteger('id_kategori');
            $table->string('judul_buku', 150);
            $table->string('pengarang', 100);
            $table->string('penerbit', 100);
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('tahun_terbit');
            $table->integer('stok');
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
