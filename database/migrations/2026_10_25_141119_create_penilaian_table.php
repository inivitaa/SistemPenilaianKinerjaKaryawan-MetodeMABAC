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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('karyawan_id')
                ->constrained('karyawan')
                ->cascadeOnDelete();

            $table->string('periode', 7);
            $table->unsignedTinyInteger('c1');
            $table->unsignedTinyInteger('c2');
            $table->unsignedTinyInteger('c3');
            $table->unsignedTinyInteger('c4');
            $table->unsignedTinyInteger('c5');

            $table->timestamps();

            $table->unique(['karyawan_id', 'periode']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
