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
       Schema::create('activities', function (Blueprint $table) {
    $table->id();

    // 👇 ESTA ES LA CLAVE
    $table->foreignId('subject_id')->constrained()->cascadeOnDelete();

    // (opcional pero recomendado según tu código)
    $table->string('title')->nullable();
    $table->string('type')->nullable();
    $table->decimal('grade', 8, 2)->nullable();
    $table->decimal('max_grade', 8, 2)->nullable();
    $table->date('activity_date')->nullable();
    $table->text('notes')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
