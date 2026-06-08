<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Change `img` column to TEXT nullable to support long external URLs.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('beritas')) return;
        if (!Schema::hasColumn('beritas', 'img')) return;

        // Note: changing column types may require doctrine/dbal installed in some setups.
        Schema::table('beritas', function (Blueprint $table) {
            $table->text('img')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     * Change `img` column back to VARCHAR(255) nullable.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('beritas')) return;
        if (!Schema::hasColumn('beritas', 'img')) return;

        Schema::table('beritas', function (Blueprint $table) {
            $table->string('img', 255)->nullable()->change();
        });
    }
};
