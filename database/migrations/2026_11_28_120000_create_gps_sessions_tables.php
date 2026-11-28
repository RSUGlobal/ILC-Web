<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gps_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 16)->default('teach');
            $table->foreignId('host_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('duty_session_id')->nullable()->constrained('gps_sessions')->nullOnDelete();
            $table->string('join_code', 8)->unique();
            $table->string('title');
            $table->string('course_code')->nullable();
            $table->string('host_name');
            $table->string('host_code')->nullable();
            $table->string('day')->nullable();
            $table->unsignedSmallInteger('week_no')->nullable();
            $table->string('planned_in', 8)->nullable();
            $table->string('planned_out', 8)->nullable();
            $table->decimal('center_lat', 10, 7);
            $table->decimal('center_lng', 10, 7);
            $table->unsignedSmallInteger('radius_m')->default(28);
            $table->string('place', 16)->default('b7');
            $table->boolean('head_section')->default(false);
            $table->string('status', 16)->default('open');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('gps_presences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('gps_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('display_name');
            $table->string('role', 32);
            $table->string('student_code')->nullable();
            $table->string('origin', 16)->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->unsignedInteger('distance_m')->nullable();
            $table->string('status', 16)->default('present');
            $table->string('duty', 16)->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('weak_since')->nullable();
            $table->timestamps();
            $table->unique(['session_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gps_presences');
        Schema::dropIfExists('gps_sessions');
    }
};
