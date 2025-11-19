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
        Schema::create('trans_sewa', function (Blueprint $table) {
            $table->id('id_sewa');
            $table->foreignId('id_titip')->constrained('trans_titip', 'id_titip')->onDelete('cascade');
            $table->date('tgl_awal');
            $table->date('tgl_berakhir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trans_sewa');
    }
};
