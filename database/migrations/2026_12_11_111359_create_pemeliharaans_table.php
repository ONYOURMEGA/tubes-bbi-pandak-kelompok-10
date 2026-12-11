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
        Schema::create('pemeliharaan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_kegiatan')->index();
            $table->foreignId('jenis_ikan_id')->constrained('jenis_ikan')->restrictOnDelete();
            $table->foreignId('kolam_id')->constrained('kolam')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->string('kondisi'); // Baik, Cukup, Kurang
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};
