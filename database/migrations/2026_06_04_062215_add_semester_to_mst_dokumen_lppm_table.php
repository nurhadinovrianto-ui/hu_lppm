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
        Schema::table('mst_dokumen_lppm', function (Blueprint $table) {
            $table->string('semester', 20)->nullable()->after('tahun');
            $table->unsignedInteger('id_kategori')->nullable()->after('kategori');
            
            $table->foreign('id_kategori')->references('id_kategori')->on('mst_kategori_katalog')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mst_dokumen_lppm', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
            $table->dropColumn(['id_kategori', 'semester']);
        });
    }
};
