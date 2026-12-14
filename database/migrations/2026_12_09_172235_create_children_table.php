<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('immunizations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
        $table->string('vaccine_name');
        $table->date('immunization_date');
        $table->unsignedTinyInteger('dose_number')->default(1);
        $table->string('officer_name')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('immunizations');
    }
};