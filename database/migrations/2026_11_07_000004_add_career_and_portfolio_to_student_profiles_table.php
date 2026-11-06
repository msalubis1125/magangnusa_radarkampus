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
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('cv_url', 500)->nullable()->after('academic_status');
            $table->string('linkedin_url', 255)->nullable()->after('cv_url');
            $table->string('portfolio_url', 255)->nullable()->after('linkedin_url');
            $table->string('domicile_city', 100)->nullable()->after('portfolio_url');
            $table->string('career_interest', 255)->nullable()->after('domicile_city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn(['cv_url', 'linkedin_url', 'portfolio_url', 'domicile_city', 'career_interest']);
        });
    }
};
