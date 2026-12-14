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
            $table->text('author')->nullable()->after('judul_dokumen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mst_dokumen_lppm', function (Blueprint $table) {
            $table->dropColumn('author');
        });
    }
};
