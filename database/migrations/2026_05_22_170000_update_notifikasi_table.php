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
        if (Schema::hasTable('notifikasi')) {
            Schema::table('notifikasi', function (Blueprint $table) {
                if (Schema::hasColumn('notifikasi', 'id_notif') && !Schema::hasColumn('notifikasi', 'id')) {
                    $table->renameColumn('id_notif', 'id');
                }
                if (Schema::hasColumn('notifikasi', 'pesan') && !Schema::hasColumn('notifikasi', 'isi')) {
                    $table->renameColumn('pesan', 'isi');
                }
                if (!Schema::hasColumn('notifikasi', 'url')) {
                    $table->string('url', 500)->nullable()->after('is_read');
                }
                if (!Schema::hasColumn('notifikasi', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable()->after('created_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('notifikasi')) {
            Schema::table('notifikasi', function (Blueprint $table) {
                if (Schema::hasColumn('notifikasi', 'id') && !Schema::hasColumn('notifikasi', 'id_notif')) {
                    $table->renameColumn('id', 'id_notif');
                }
                if (Schema::hasColumn('notifikasi', 'isi') && !Schema::hasColumn('notifikasi', 'pesan')) {
                    $table->renameColumn('isi', 'pesan');
                }
                if (Schema::hasColumn('notifikasi', 'url')) {
                    $table->dropColumn('url');
                }
                if (Schema::hasColumn('notifikasi', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
            });
        }
    }
};
