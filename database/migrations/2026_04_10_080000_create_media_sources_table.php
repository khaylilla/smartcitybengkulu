<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('media_sources', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->string('identifier'); // e.g. username or domain
            $table->string('name')->nullable();
            $table->boolean('verified')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('media_sources');
    }
};
