<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memorials', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('brand_name')->default('Recuerdo Eterno');
            $table->string('funeral_home_name')->default('Memorial San Ángel');
            $table->string('full_name');
            $table->string('short_name')->nullable();
            $table->string('birth_year', 10)->nullable();
            $table->string('birth_place')->nullable();
            $table->string('birth_date', 30)->nullable();
            $table->string('death_year', 10)->nullable();
            $table->string('death_place')->nullable();
            $table->string('death_date', 30)->nullable();
            $table->string('age_text', 40)->nullable();
            $table->string('service_title')->nullable();
            $table->string('service_city')->nullable();
            $table->string('service_date', 30)->nullable();
            $table->string('service_time', 30)->nullable();
            $table->string('disposition_type')->default('Cremación');
            $table->string('disposition_place')->nullable();
            $table->string('disposition_date', 30)->nullable();
            $table->string('short_url_label')->nullable();
            $table->unsignedInteger('visits')->default(1);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memorials');
    }
};
