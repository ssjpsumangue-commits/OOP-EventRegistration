<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('attendee')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id(); $table->string('title'); $table->text('description'); $table->string('category')->default('Conference');
            $table->string('venue'); $table->dateTime('start_date'); $table->dateTime('end_date'); $table->date('registration_deadline');
            $table->unsignedInteger('capacity'); $table->string('status')->default('published'); $table->string('cover_color')->default('#dce9e4'); $table->timestamps();
            $table->index(['status', 'start_date']);
        });
        Schema::create('speakers', function (Blueprint $table) { $table->id(); $table->string('name'); $table->text('biography')->nullable(); $table->string('specialization')->nullable(); $table->string('photo')->nullable(); $table->timestamps(); });
        Schema::create('event_speaker', function (Blueprint $table) { $table->foreignId('event_id')->constrained()->cascadeOnDelete(); $table->foreignId('speaker_id')->constrained()->cascadeOnDelete(); $table->primary(['event_id', 'speaker_id']); });
        Schema::create('event_schedules', function (Blueprint $table) { $table->id(); $table->foreignId('event_id')->constrained()->cascadeOnDelete(); $table->string('session_title'); $table->dateTime('start_time'); $table->dateTime('end_time'); $table->string('room')->nullable(); $table->timestamps(); });
        Schema::create('ticket_types', function (Blueprint $table) { $table->id(); $table->foreignId('event_id')->constrained()->cascadeOnDelete(); $table->string('name'); $table->decimal('price', 10, 2)->default(0); $table->unsignedInteger('quantity'); $table->timestamps(); });
        Schema::create('registrations', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('event_id')->constrained()->cascadeOnDelete(); $table->string('status')->default('confirmed'); $table->dateTime('registered_at'); $table->timestamps(); $table->unique(['user_id', 'event_id']); });
        Schema::create('tickets', function (Blueprint $table) { $table->id(); $table->foreignId('registration_id')->unique()->constrained()->cascadeOnDelete(); $table->foreignId('ticket_type_id')->constrained()->restrictOnDelete(); $table->string('ticket_code')->unique(); $table->string('qr_code')->nullable(); $table->string('status')->default('valid'); $table->timestamps(); });
        Schema::create('attendances', function (Blueprint $table) { $table->id(); $table->foreignId('ticket_id')->unique()->constrained()->cascadeOnDelete(); $table->foreignId('staff_id')->constrained('users')->restrictOnDelete(); $table->dateTime('check_in_time'); $table->string('status')->default('checked_in'); $table->timestamps(); });
        Schema::create('certificates', function (Blueprint $table) { $table->id(); $table->foreignId('attendance_id')->unique()->constrained()->cascadeOnDelete(); $table->string('certificate_code')->unique(); $table->string('file_path')->nullable(); $table->dateTime('issued_at'); $table->timestamps(); });
        Schema::create('audit_logs', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('action'); $table->text('description')->nullable(); $table->timestamps(); });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs'); Schema::dropIfExists('certificates'); Schema::dropIfExists('attendances'); Schema::dropIfExists('tickets');
        Schema::dropIfExists('registrations'); Schema::dropIfExists('ticket_types'); Schema::dropIfExists('event_schedules'); Schema::dropIfExists('event_speaker'); Schema::dropIfExists('speakers'); Schema::dropIfExists('events');
        Schema::table('users', function (Blueprint $table) { $table->dropColumn(['role', 'is_active']); });
    }
};
