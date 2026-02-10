<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pakaians', function (Blueprint $table) {
            $table->integer('durasi_tambahan')->nullable()->after('jumlah_pakaian');
        });
    }

    public function down(): void
    {
        Schema::table('pakaians', function (Blueprint $table) {
            $table->dropColumn('durasi_tambahan');
        });
    }
};
