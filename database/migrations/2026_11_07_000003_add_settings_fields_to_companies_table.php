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
        Schema::table('companies', function (Blueprint $table) {
            $table->text('address')->nullable()->after('city');
            $table->string('default_work_mode')->default('hybrid')->after('address'); // wfo, hybrid, remote
            $table->unsignedSmallInteger('work_hours_per_week')->default(40)->after('default_work_mode');
            $table->string('selection_method')->default('portfolio_interview')->after('work_hours_per_week'); // portfolio_interview, technical_test, interview_only, fast_track
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['address', 'default_work_mode', 'work_hours_per_week', 'selection_method']);
        });
    }
};
