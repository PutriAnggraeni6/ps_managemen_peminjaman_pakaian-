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
    Schema::create('penyewaans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pakaian_id')->constrained('pakaians')->cascadeOnDelete();
        $table->string('nama_penyewa');
        $table->date('tanggal_mulai');
        $table->integer('durasi_sewa');
        $table->date('tanggal_selesai');
        $table->integer('total_hari');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};
