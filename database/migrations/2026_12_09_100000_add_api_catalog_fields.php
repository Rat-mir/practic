<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->date('birthday')->nullable());
        Schema::table('categories', fn (Blueprint $t) => $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete());
        Schema::table('movies', function (Blueprint $t) {
            $t->unsignedSmallInteger('duration')->default(0);
            $t->unsignedTinyInteger('age')->default(0);
            $t->string('link_img')->nullable();
            $t->string('link_kinopoisk')->nullable();
            $t->string('link_video')->default('');
        });
        Schema::table('reviews', fn (Blueprint $t) => $t->softDeletes());
    }

    public function down(): void
    {
        Schema::table('reviews', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('movies', fn (Blueprint $t) => $t->dropColumn(['duration', 'age', 'link_img', 'link_kinopoisk', 'link_video']));
        Schema::table('categories', fn (Blueprint $t) => $t->dropConstrainedForeignId('parent_id'));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('birthday'));
    }
};
