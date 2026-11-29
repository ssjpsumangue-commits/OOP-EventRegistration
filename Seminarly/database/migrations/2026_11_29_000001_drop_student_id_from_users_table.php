<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'student_id')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['student_id']);
            $table->dropColumn('student_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'student_id')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('student_id')->nullable()->unique();
        });
    }
};
