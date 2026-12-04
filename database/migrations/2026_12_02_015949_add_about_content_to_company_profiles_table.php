<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            // Visi dan Misi
            $table->longText('vision')->nullable();
            $table->json('missions')->nullable();

            // Core Values
            $table->json('core_values')->nullable();

            // Keunggulan SCM
            $table->json('advantages')->nullable();

            // Alur Kerja
            $table->json('workflows')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'vision',
                'missions',
                'core_values',
                'advantages',
                'workflows',
            ]);
        });
    }
};
