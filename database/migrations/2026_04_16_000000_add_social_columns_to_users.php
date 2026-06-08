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
        // Add email column if it doesn't exist (nullable)
        if (! Schema::hasColumn('users', 'email')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email')->nullable();
            });
        }

        // Add provider and provider_id columns if missing
        if (! Schema::hasColumn('users', 'provider')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('provider')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'provider_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('provider_id')->nullable();
            });
        }

        // Add composite index if not exists
        Schema::table('users', function (Blueprint $table) {
            try {
                $table->index(['provider', 'provider_id'], 'users_provider_provider_id_index');
            } catch (\Throwable $e) {
                // ignore if index creation fails (already exists)
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            try {
                $table->dropIndex('users_provider_provider_id_index');
            } catch (\Throwable $e) {
                // ignore
            }
        });

        if (Schema::hasColumn('users', 'provider_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('provider_id');
            });
        }

        if (Schema::hasColumn('users', 'provider')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('provider');
            });
        }

        // Do not drop email blindly if it existed before; skip dropping email to be safe
    }
};
