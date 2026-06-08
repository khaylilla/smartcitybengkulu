<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('galeri', function (Blueprint $table) {
            if (!Schema::hasColumn('galeri', 'link')) {
                $table->string('link')->nullable()->after('thumbnail_url');
            }
        });

        // Copy existing link_url values into link where present
        try {
            DB::table('galeri')->whereNotNull('link_url')->update(['link' => DB::raw('link_url')]);
        } catch (\Exception $e) {
            // ignore if DB driver doesn't support raw copy
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('galeri', function (Blueprint $table) {
            if (Schema::hasColumn('galeri', 'link')) {
                $table->dropColumn('link');
            }
        });
    }
};
