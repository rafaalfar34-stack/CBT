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
        if (Schema::hasColumn('galeri', 'gambar_url') && ! Schema::hasColumn('galeri', 'gambar')) {
            Schema::table('galeri', function (Blueprint $table) {
                $table->renameColumn('gambar_url', 'gambar');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('galeri', 'gambar') && ! Schema::hasColumn('galeri', 'gambar_url')) {
            Schema::table('galeri', function (Blueprint $table) {
                $table->renameColumn('gambar', 'gambar_url');
            });
        }
    }
};
