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
        Schema::create('servis', function (Blueprint $table) {
            $table->id('id_servis');
            $table->string('plat_nomor', 15);
            $table->foreign('plat_nomor')->references('plat_nomor')->on('kendaraan')->cascadeOnDelete();
            $table->foreignId('id_mekanik')->constrained('mekanik', 'id_mekanik')->cascadeOnDelete();
            $table->date('tanggal_servis');
            $table->text('deskripsi');
            $table->decimal('total_biaya', 12, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
