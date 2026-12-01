<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Replaces the fixed option_a..option_d / correct_option columns with:
 *  - options          JSON list of option texts (2-8 options, lettered A-H by position)
 *  - correct_options  JSON list of correct letters, e.g. ["A"] or ["A","E"]
 *  - is_multiple      true when the customer must pick several answers
 * Votes and comments store the picked letters as a sorted string ("A" or "AE").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_questions', function (Blueprint $table) {
            $table->json('options')->nullable()->after('topic');
            $table->json('correct_options')->nullable()->after('options');
            $table->boolean('is_multiple')->default(false)->after('correct_options');
        });

        DB::table('exam_questions')->orderBy('id')->each(function ($row) {
            $options = array_values(array_filter(
                [$row->option_a, $row->option_b, $row->option_c, $row->option_d],
                fn ($v) => $v !== null && trim($v) !== ''
            ));

            DB::table('exam_questions')->where('id', $row->id)->update([
                'options' => $options ? json_encode($options) : null,
                'correct_options' => $row->correct_option ? json_encode([$row->correct_option]) : null,
                'is_multiple' => false,
            ]);
        });

        Schema::table('exam_questions', function (Blueprint $table) {
            $table->dropColumn(['option_a', 'option_b', 'option_c', 'option_d', 'correct_option']);
        });

        Schema::table('exam_question_votes', function (Blueprint $table) {
            $table->string('selected_option', 8)->change();
        });

        Schema::table('exam_question_comments', function (Blueprint $table) {
            $table->string('selected_option', 8)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('exam_questions', function (Blueprint $table) {
            $table->text('option_a')->nullable()->after('topic');
            $table->text('option_b')->nullable()->after('option_a');
            $table->text('option_c')->nullable()->after('option_b');
            $table->text('option_d')->nullable()->after('option_c');
            $table->char('correct_option', 1)->nullable()->after('option_d');
        });

        // Best effort: only the first four options and the first correct letter fit the old shape.
        DB::table('exam_questions')->orderBy('id')->each(function ($row) {
            $options = json_decode($row->options ?? '[]', true) ?: [];
            $correct = json_decode($row->correct_options ?? '[]', true) ?: [];

            DB::table('exam_questions')->where('id', $row->id)->update([
                'option_a' => $options[0] ?? null,
                'option_b' => $options[1] ?? null,
                'option_c' => $options[2] ?? null,
                'option_d' => $options[3] ?? null,
                'correct_option' => $correct[0] ?? null,
            ]);
        });

        Schema::table('exam_questions', function (Blueprint $table) {
            $table->dropColumn(['options', 'correct_options', 'is_multiple']);
        });

        DB::table('exam_question_votes')->whereRaw('CHAR_LENGTH(selected_option) > 1')->delete();
        DB::table('exam_question_comments')->whereRaw('CHAR_LENGTH(selected_option) > 1')->update(['selected_option' => null]);

        Schema::table('exam_question_votes', function (Blueprint $table) {
            $table->char('selected_option', 1)->change();
        });

        Schema::table('exam_question_comments', function (Blueprint $table) {
            $table->char('selected_option', 1)->nullable()->change();
        });
    }
};
