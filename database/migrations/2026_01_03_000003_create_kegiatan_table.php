<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('set null');
            $table->string('nama_kegiatan');
            $table->string('kategori')->default('Ekskul Rutin');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_kegiatan');
            $table->string('tempat')->nullable();
            $table->integer('kuota')->default(50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
