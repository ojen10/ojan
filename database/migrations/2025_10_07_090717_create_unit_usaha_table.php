<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('nama_unit');
            $table->string('kategori');
            $table->string('pimpinan');
            $table->enum('status', ['aktif', 'tidak aktif'])->default('aktif');
            $table->decimal('pendapatan_bulan', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_usaha');
    }
};
