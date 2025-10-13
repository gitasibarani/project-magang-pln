<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perpanjangan_asets', function (Blueprint $table) {
            $table->id();

            // relasi ke tabel product dan user (yang mengajukan)
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // kode unik perpanjangan, seperti PRP-20251001
            $table->string('kode_perpanjangan')->unique();

            // tanggal pengajuan & perpanjangan baru
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_perpanjangan')->nullable();

            // alasan dari user
            $table->string('keterangan');

            // status perpanjangan
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');

            // tanggal disetujui (kalau ada)
            $table->date('tanggal_disetujui')->nullable();

            // catatan tambahan (misal alasan penolakan)
            $table->text('catatan')->nullable();

            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('perpanjangan_asets');
    }
};
