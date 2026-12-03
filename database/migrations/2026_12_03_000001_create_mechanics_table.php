<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mechanics', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('pit', 20)->nullable();
            $table->string('position', 50);
            $table->enum('specialization', ['Mesin', 'Kelistrikan', 'CVT', 'Umum'])->default('Umum');
            $table->string('phone', 15);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mechanics');
    }
};
