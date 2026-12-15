<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'status_id')) {
                $table->foreignId('status_id')
                    ->nullable()
                    ->after('email')
                    ->constrained('statuses')
                    ->nullOnDelete();
            }

            // Guard against duplicate column if 2026_12_14_183058 already ran on an existing DB.
            if (! Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }

            // Ensure password is nullable on existing databases without needing migrate:fresh.
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'status_id')) {
                $table->dropForeign(['status_id']);
                $table->dropColumn('status_id');
            }

            if (Schema::hasColumn('users', 'deleted_at')) {
                $table->dropColumn('deleted_at');
            }
        });
    }
};
