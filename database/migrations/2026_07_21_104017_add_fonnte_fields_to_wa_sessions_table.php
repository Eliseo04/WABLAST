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
        Schema::table('wa_sessions', function (Blueprint $table) {
            $table->foreignId('admin_id')
                ->nullable()
                ->after('id')
                ->unique()
                ->constrained('admin')
                ->nullOnDelete();

            $table->string('device_token', 255)
                ->nullable()
                ->after('device_name');

            $table->timestamp('last_checked_at')
                ->nullable()
                ->after('last_connected_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wa_sessions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('admin_id');
            $table->dropColumn(['device_token', 'last_checked_at']);
        });
    }
};