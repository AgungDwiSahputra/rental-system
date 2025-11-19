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
        Schema::create('trans_titip', function (Blueprint $table) {
            $table->id('id_titip');
            $table->foreignId('id_kendaraan')->constrained('m_kendaraan', 'id_kendaraan')->onDelete('cascade');
            $table->date('tgl_titip');
            $table->decimal('harga_sewa', 15, 2);
            $table->date('tgl_berakhir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trans_titip');
    }
};
