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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->string('brief');
            $table->unsignedBigInteger('teacher_id');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->enum('level', ['beginner', 'intermediate', 'advanced']);
            $table->enum('language', ['english', 'german', 'french', 'persian']);
            $table->boolean('is_special')->default(0);
            $table->unsignedInteger('duration');
            $table->integer('total_videos');
            $table->decimal('price', 10, 2);
            $table->unsignedTinyInteger('discount')->nullable();
            $table->boolean('has_discount')->default(0);
            $table->text('description');

            $table->string('video_link')->nullable();
            $table->string('media')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
