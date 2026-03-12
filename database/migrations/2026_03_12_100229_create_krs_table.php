<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::create('krs', function (Blueprint $table) {
         $table->id();
         $table->char('npm',10);
         $table->char('kode_mk',8);

        $table->foreign('npm')
          ->references('npm')
          ->on('mahasiswa')
          ->onDelete('cascade');

         $table->foreign('kode_mk')
          ->references('kode_mk')
          ->on('matakuliah')
          ->onDelete('cascade');

         $table->timestamps();
        });
    }

 
    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
