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
        Schema::table('institutions', function (Blueprint $table) {
            $table->string('logo_path')->nullable()->after('contact_email');
            $table->string('brand_color')->default('#022B5E')->after('logo_path');
            $table->string('official_seal_text')->nullable()->after('brand_color');
            $table->string('rector_sk_reference')->nullable()->after('official_seal_text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropColumn([
                'logo_path',
                'brand_color',
                'official_seal_text',
                'rector_sk_reference',
            ]);
        });
    }
};
