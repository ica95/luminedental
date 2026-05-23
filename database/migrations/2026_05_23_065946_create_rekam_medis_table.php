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
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reservasi_id')
                  ->constrained('reservasi')
                  ->onDelete('cascade');

            $table->foreignId('pasien_id')
                  ->constrained('pasien')
                  ->onDelete('cascade');

            $table->foreignId('dokter_id')
                  ->constrained('dokter')
                  ->onDelete('cascade');

            $table->date('tanggal_periksa');

            $table->text('diagnosa');
            $table->text('tindakan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};