<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            // Informasi proyek
            $table->string('project_name');
            $table->text('project_description')->nullable();
            $table->string('project_image')->nullable();
            $table->string('service_category')->nullable();

            // Statistik proyek
            $table->string('statistic_value')->nullable();
            $table->string('statistic_description')->nullable();

            // Testimoni
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('testimonial');

            // Informasi pemberi testimoni
            $table->string('client_name');
            $table->string('client_position')->nullable();
            $table->string('client_photo')->nullable();

            // Pengaturan tampilan
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
