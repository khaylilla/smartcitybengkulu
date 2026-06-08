<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('tipe')->default('foto'); // foto|video
            $table->string('thumbnail_type')->default('url'); // url|file
            $table->text('thumbnail_url')->nullable();
            $table->string('thumbnail_path')->nullable(); // stored file path
            $table->date('posting_date')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('galeri');
    }
};
