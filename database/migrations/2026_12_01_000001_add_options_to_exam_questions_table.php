<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_questions', function (Blueprint $table) {
            $table->string('topic')->nullable()->after('question');
            $table->text('option_a')->nullable()->after('topic');
            $table->text('option_b')->nullable()->after('option_a');
            $table->text('option_c')->nullable()->after('option_b');
            $table->text('option_d')->nullable()->after('option_c');
            $table->char('correct_option', 1)->nullable()->after('option_d');
        });
    }

    public function down(): void
    {
        Schema::table('exam_questions', function (Blueprint $table) {
            $table->dropColumn(['topic', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option']);
        });
    }
};
