<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('user'));
        $make = fn (string $name, Closure $cols) => Schema::create($name, function (Blueprint $t) use ($cols) {
            $t->id(); $cols($t); $t->timestamps();
        });
        $make('academic_events', function ($t) {
            $t->foreignId('user_id')->constrained();
            $t->string('title'); $t->text('description')->nullable();
            $t->string('academic_year'); $t->string('semester')->index();
            $t->date('start_date'); $t->date('end_date')->nullable();
        });
        $make('news', function ($t) {
            $t->foreignId('user_id')->constrained();
            $t->string('title'); $t->string('slug')->unique(); $t->text('content');
            $t->string('image_url')->nullable(); $t->timestamp('published_at')->nullable();
        });
        $make('announcements', function ($t) {
            $t->foreignId('user_id')->constrained();
            $t->string('title'); $t->text('content'); $t->timestamp('published_at')->nullable();
        });
        $make('faculties', fn ($t) => $t->string('name'));
        $make('study_programs', function ($t) {
            $t->foreignId('faculty_id')->constrained();
            $t->string('name'); $t->string('level'); $t->text('description')->nullable();
        });
        $make('facilities', function ($t) {
            $t->string('name'); $t->text('description'); $t->string('image_url')->nullable();
        });
        $make('hero_slides', function ($t) {
            $t->string('title'); $t->string('subtitle')->nullable();
            $t->string('image_url'); $t->integer('sort_order')->default(0);
        });
        $make('site_settings', function ($t) { $t->string('key')->unique(); $t->text('value'); });
    }

    public function down(): void
    {
        foreach (['site_settings','hero_slides','facilities','study_programs','faculties','announcements','news','academic_events'] as $n) Schema::dropIfExists($n);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
