<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skala_penilaian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kriteria_id')
                ->constrained('kriteria')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('nilai');
            $table->text('deskripsi');

            $table->timestamps();

            $table->unique(['kriteria_id', 'nilai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skala_penilaian');
    }
};
