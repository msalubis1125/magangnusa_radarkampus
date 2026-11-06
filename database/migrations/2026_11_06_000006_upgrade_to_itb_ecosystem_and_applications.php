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
        Schema::table('application_logs', function (Blueprint $table) {
            $table->text('partner_notes')->nullable()->after('notes');
            $table->dateTime('interview_scheduled_at')->nullable()->after('partner_notes');
            $table->foreignId('supervisor_id')->nullable()->after('interview_scheduled_at')->constrained('users')->nullOnDelete();
            $table->dateTime('supervisor_approved_at')->nullable()->after('supervisor_id');
            $table->text('supervisor_notes')->nullable()->after('supervisor_approved_at');
            $table->string('verification_token')->nullable()->unique()->after('supervisor_notes');
            $table->string('official_letter_number')->nullable()->after('verification_token');
            $table->text('schedule_ai_summary')->nullable()->after('official_letter_number');
            $table->json('schedule_milestones')->nullable()->after('schedule_ai_summary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_logs', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']);
            $table->dropColumn([
                'partner_notes',
                'interview_scheduled_at',
                'supervisor_id',
                'supervisor_approved_at',
                'supervisor_notes',
                'verification_token',
                'official_letter_number',
                'schedule_ai_summary',
                'schedule_milestones',
            ]);
        });
    }
};
