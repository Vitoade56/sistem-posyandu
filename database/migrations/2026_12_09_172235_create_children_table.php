<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();                 // NIK (16 digit, string agar angka 0 di depan tidak hilang)
            $table->string('name');                              // nama balita
            $table->date('birth_date');                          // tanggal lahir
            $table->enum('gender', ['L', 'P']);                  // jenis kelamin
            $table->decimal('birth_weight', 4, 2);               // berat badan lahir (kg)
            $table->text('address');                             // alamat
            $table->string('mother_name');                       // nama ibu/wali
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};