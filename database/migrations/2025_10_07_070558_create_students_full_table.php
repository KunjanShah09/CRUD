<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students_full', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('mobile');
            $table->string('gender');
            $table->json('hobbies')->nullable();
            $table->string('course');
            $table->date('admission_date');
            $table->time('preferred_time')->nullable();
            $table->dateTime('interview_schedule')->nullable();
            $table->integer('age')->nullable();
            $table->integer('skill_level')->default(5);
            $table->string('favorite_color')->default('#0000ff');
            $table->string('portfolio_url')->nullable();
            $table->text('about')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('form_source')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students_full');
    }
};
