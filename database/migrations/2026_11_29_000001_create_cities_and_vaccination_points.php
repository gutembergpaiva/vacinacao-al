<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table): void {
            $table->unsignedBigInteger('id')->primary();
            $table->string('name', 120);
            $table->char('state', 2);
        });

        Schema::create('vaccination_points', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('city_id')->constrained('cities')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('address')->nullable();
            $table->string('source_url', 500)->nullable();
            $table->string('source_key', 60)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccination_points');
        Schema::dropIfExists('cities');
    }
};
