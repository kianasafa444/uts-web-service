<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            Schema::create('peminjaman', function (Blueprint $table) {
                $table->id();
                $table->string('nama_peminjam');
                $table->foreignId('book_id')->constrained()->cascadeOnDelete();
                $table->date('tanggal_pinjam');
                $table->date('tanggal_kembali')->nullable();
                $table->timestamps();
            });
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
