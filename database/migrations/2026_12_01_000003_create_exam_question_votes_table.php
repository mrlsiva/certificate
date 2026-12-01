<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_question_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('session_id', 100)->nullable();
            $table->char('selected_option', 1);
            $table->timestamps();

            $table->unique(['exam_question_id', 'customer_id']);
            $table->unique(['exam_question_id', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_question_votes');
    }
};
