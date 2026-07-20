<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah kolom delay (detik antar pesan), default 30 sesuai default di form
        if (!Schema::hasColumn('broadcasts', 'delay')) {
            Schema::table('broadcasts', function (Blueprint $table) {
                $table->unsignedInteger('delay')->default(30)->after('message');
            });
        }

        // Tambah nilai 'stopped' ke enum status broadcasts (buat tombol "Hentikan")
        DB::statement("ALTER TABLE broadcasts MODIFY status ENUM('draft','scheduled','sending','sent','failed','stopped') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("UPDATE broadcasts SET status = 'failed' WHERE status = 'stopped'");
        DB::statement("ALTER TABLE broadcasts MODIFY status ENUM('draft','scheduled','sending','sent','failed') DEFAULT 'draft'");

        if (Schema::hasColumn('broadcasts', 'delay')) {
            Schema::table('broadcasts', function (Blueprint $table) {
                $table->dropColumn('delay');
            });
        }
    }
};