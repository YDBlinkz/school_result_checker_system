<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('result_id')->constrained()->onDelete('cascade');
            $table->string('subject_name', 100);
            $table->string('subject_code', 20)->nullable();
            $table->integer('max_marks')->default(100);
            $table->integer('obtained_marks');
            $table->string('grade', 5)->nullable();
            $table->decimal('points', 3, 1)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->string('teacher_name', 100)->nullable();
            $table->timestamps();
            
            $table->index(['result_id', 'subject_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_scores');
    }
};
