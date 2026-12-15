<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->date('examined_at');
            $table->decimal('weight', 5, 2);               // kg
            $table->decimal('height', 5, 1);               // cm
            $table->decimal('head_circumference', 4, 1)->nullable(); // cm (opsional)
            $table->string('nutrition_status')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['child_id', 'examined_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_records');
    }
};