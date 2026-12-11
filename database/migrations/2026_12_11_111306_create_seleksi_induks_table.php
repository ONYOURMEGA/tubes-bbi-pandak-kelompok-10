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
        Schema::create('seleksi_induk', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_kegiatan')->index();
            $table->foreignId('jenis_ikan_id')->constrained('jenis_ikan')->restrictOnDelete();
            $table->unsignedInteger('jumlah_induk');
            $table->string('kondisi_induk');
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
        Schema::dropIfExists('seleksi_induks');
    }
};
