<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150)->index();
            $table->unsignedBigInteger('user_id')->default(1)->index();
            $table->unsignedBigInteger('artist_id')->index();
            $table->unsignedBigInteger('category_id')->index();
            $table->string('image', 1024)->nullable();
            $table->string('file', 1024);
            $table->integer('views')->default(0)->index();
            $table->string('slug', 150)->index();
            $table->boolean('featured')->default(false)->index();
            $table->text('lyrics')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};

