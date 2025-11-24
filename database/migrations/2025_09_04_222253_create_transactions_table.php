<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laptop_id')->constrained()->onDelete('cascade'); // relasi ke tabel laptops
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // relasi ke tabel users
            $table->string('nama');
            $table->string('hp');
            $table->integer('jumlah')->default(1);
            $table->integer('durasi')->default(1);
            $table->enum('durasi_type', ['hari', 'bulan', 'tahun'])->default('hari');
            $table->decimal('total_price', 15, 2);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->date('tgl_mulai')->nullable();
            $table->string('ktp_path')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
