<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('club_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('parent')->nullable();
            $table->string('town')->nullable();
            $table->string('school_year');
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('hours')->nullable();
            $table->string('facebook')->nullable();
            $table->text('sheikh')->nullable();
            $table->timestamps();
        });

        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('circles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->char('registration_number', 8)->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('search')->index(); // the name without hamzas and marks, see Arabic::plain
            $table->char('gender', 1);
            $table->date('birth_date');
            $table->foreignId('circle_id')->constrained()->restrictOnDelete();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('hizb')->default(0);
            $table->string('guardian_phone')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // One report per circle and day; one line per student in it
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('circle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('held_on')->index();
            $table->timestamps();
            $table->unique(['circle_id', 'held_on']);
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('status', 10);
            $table->unsignedTinyInteger('hizb');
            $table->string('surah')->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();
            $table->unique(['report_id', 'student_id']);
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('icon');
            $table->string('text');
            $table->foreignId('circle_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        foreach (['activities', 'attendances', 'reports', 'students', 'circles', 'levels', 'club_settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
