<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Keep the original column for compatibility; new films use the pivot.
        Schema::table('movies', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->change();
        });

        Schema::create('category_movie', function (Blueprint $table) {
            $table->foreignId('movie_id')->constrained('movies')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->primary(['movie_id', 'category_id']);
        });

        DB::table('movies')->whereNotNull('category_id')->orderBy('id')
            ->chunkById(200, function ($movies) {
                foreach ($movies as $movie) {
                    DB::table('category_movie')->insert([
                        'movie_id' => $movie->id,
                        'category_id' => $movie->category_id,
                    ]);
                }
            });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained('movies')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_approved')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained('movies')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->timestamps();
            $table->unique(['movie_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('category_movie');
        Schema::table('users', fn (Blueprint $table) => $table->dropSoftDeletes());
        // category_id stays nullable: new films may have no legacy category.
    }
};
