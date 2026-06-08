<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('trending_items', function (Blueprint $table) {
            if (!Schema::hasColumn('trending_items', 'title')) {
                $table->text('title')->nullable()->after('platform');
            }
            if (!Schema::hasColumn('trending_items', 'source')) {
                $table->string('source')->nullable()->after('title');
            }
            if (!Schema::hasColumn('trending_items', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('url');
            }
        });
    }

    public function down()
    {
        Schema::table('trending_items', function (Blueprint $table) {
            if (Schema::hasColumn('trending_items', 'published_at')) {
                $table->dropColumn('published_at');
            }
            if (Schema::hasColumn('trending_items', 'source')) {
                $table->dropColumn('source');
            }
            if (Schema::hasColumn('trending_items', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};
