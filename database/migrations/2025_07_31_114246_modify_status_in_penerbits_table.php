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
        Schema::table('penerbits', function (Blueprint $table) {
            // Mengubah kolom yang sudah ada
            $table->enum('status', ['Aktif', 'Tidak Aktif', 'Menunggu Persetujuan'])->default('Menunggu Persetujuan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerbits', function (Blueprint $table) {
            //
        });
    }
};
