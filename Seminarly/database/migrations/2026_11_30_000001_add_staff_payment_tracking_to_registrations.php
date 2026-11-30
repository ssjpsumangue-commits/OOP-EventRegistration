<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status');
            $table->foreignId('paid_by')->nullable()->after('payment_method')->constrained('users')->nullOnDelete();
            $table->dateTime('paid_at')->nullable()->after('paid_by');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('paid_by');
            $table->dropColumn(['payment_method', 'paid_at']);
        });
    }
};
