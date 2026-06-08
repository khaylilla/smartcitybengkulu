<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('trending_items', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->text('caption')->nullable();
            $table->string('img')->nullable();
            $table->string('video')->nullable();
            $table->string('url')->nullable();
            $table->string('likes')->nullable();
            $table->string('comments')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('trending_items');
    }
};
