<?php

namespace App\Services;

use App\Models\Training;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * Reads a CSV of IT training courses, normalises each row and validates it,
 * so the admin can preview the rows before anything is saved.
 */
class TrainingCsvImporter
{
    public const MAX_ROWS = 500;

    /** Template / export column order. */
    public const COLUMNS = [
        'title', 'category', 'level', 'mode', 'duration', 'price', 'offer_price', 'next_batch_date',
        'short_description', 'highlights', 'description', 'syllabus', 'is_featured', 'status', 'sort_order',
    ];

    /** Header spellings people commonly use, mapped to our column names. */
    private const ALIASES = [
        'course' => 'title', 'course_title' => 'title', 'course_name' => 'title', 'name' => 'title',
        'regular_fee' => 'price', 'fee' => 'price', 'fees' => 'price', 'regular_price' => 'price',
        'offer_fee' => 'offer_price', 'discount_price' => 'offer_price', 'offer' => 'offer_price',
        'next_batch' => 'next_batch_date', 'batch_date' => 'next_batch_date', 'start_date' => 'next_batch_date',
        'overview' => 'description', 'course_overview' => 'description', 'curriculum' => 'syllabus',
        'featured' => 'is_featured', 'active' => 'status', 'sort' => 'sort_order', 'order' => 'sort_order',
        'training_mode' => 'mode',
    ];

    /**
     * @return array<int, array{line: int, data: array, errors: array<int, string>, action: string}>
     */
    public function parse(string $path): array
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            throw new RuntimeException('The file could not be read.');
        }

        try {
            $header = fgetcsv($handle, null, ',', '"', '');
            if (! $header || count(array_filter($header, fn ($h) => trim((string) $h) !== '')) === 0) {
                throw new RuntimeException('The file is empty or has no header row.');
            }

            $columns = array_map(fn ($h) => $this->normaliseHeader((string) $h), $header);
            if (! in_array('title', $columns, true)) {
                throw new RuntimeException('A "title" column is required. Download the template to see the expected columns.');
            }

            $rows = [];
            $line = 1;
            while (($cells = fgetcsv($handle, null, ',', '"', '')) !== false) {
                $line++;
                if (count(array_filter($cells, fn ($c) => trim((string) $c) !== '')) === 0) {
                    continue; // blank line
                }
                if (count($rows) >= self::MAX_ROWS) {
                    throw new RuntimeException('Please upload at most '.self::MAX_ROWS.' courses at a time.');
                }

                $raw = [];
                foreach ($columns as $i => $column) {
                    if ($column !== null && ! array_key_exists($column, $raw)) {
                        $raw[$column] = $this->toUtf8(trim((string) ($cells[$i] ?? '')));
                    }
                }

                $rows[] = ['line' => $line, 'data' => $this->normaliseRow($raw)];
            }
        } finally {
            fclose($handle);
        }

        if ($rows === []) {
            throw new RuntimeException('No course rows were found under the header row.');
        }

        return $this->validate($rows);
    }

    private function validate(array $rows): array
    {
        $existing = Training::query()->pluck('id', 'title')
            ->mapWithKeys(fn ($id, $title) => [Str::lower(trim($title)) => $id]);
        $seen = [];

        foreach ($rows as &$row) {
            $validator = Validator::make($row['data'], [
                'title' => ['required', 'string', 'max:255'],
                'category' => ['nullable', 'string', 'max:100'],
                'level' => ['nullable', 'string', 'max:100'],
                'mode' => ['required', Rule::in(array_keys(Training::MODES))],
                'duration' => ['nullable', 'string', 'max:100'],
                'price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
                'offer_price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
                'next_batch_date' => ['nullable', 'date_format:Y-m-d'],
                'short_description' => ['nullable', 'string', 'max:1000'],
                'highlights' => ['nullable', 'string', 'max:3000'],
                'description' => ['nullable', 'string'],
                'syllabus' => ['nullable', 'string'],
                'is_featured' => ['boolean'],
                'status' => ['boolean'],
                'sort_order' => ['integer', 'min:0'],
            ], [
                'mode.in' => 'Mode must be Online, Classroom or Hybrid.',
                'next_batch_date.date_format' => 'Next batch date is not a valid date (use YYYY-MM-DD or DD-MM-YYYY).',
                'is_featured.boolean' => 'Featured must be Yes or No.',
                'status.boolean' => 'Active must be Yes or No.',
            ]);

            $errors = $validator->errors()->all();
            $key = Str::lower(trim((string) $row['data']['title']));

            if ($key !== '' && isset($seen[$key])) {
                $errors[] = 'Same title as line '.$seen[$key].' in this file.';
            } elseif ($key !== '') {
                $seen[$key] = $row['line'];
            }

            $row['errors'] = $errors;
            $row['existing_id'] = $existing[$key] ?? null;
            $row['action'] = $errors ? 'error' : ($row['existing_id'] ? 'update' : 'create');
        }

        return $rows;
    }

    private function normaliseHeader(string $header): ?string
    {
        $header = Str::of($this->toUtf8($header))->replace("\u{FEFF}", '')->lower()->trim()
            ->replaceMatches('/[^a-z0-9]+/', '_')->trim('_')->value();

        $header = self::ALIASES[$header] ?? $header;

        return in_array($header, self::COLUMNS, true) ? $header : null;
    }

    private function normaliseRow(array $raw): array
    {
        $get = fn (string $key) => ($raw[$key] ?? '') === '' ? null : $raw[$key];

        return [
            'title' => $get('title'),
            'category' => $get('category'),
            'level' => $get('level'),
            'mode' => $this->mode($get('mode')),
            'duration' => $get('duration'),
            'price' => $this->money($get('price')),
            'offer_price' => $this->money($get('offer_price')),
            'next_batch_date' => $this->date($get('next_batch_date')),
            'short_description' => $get('short_description'),
            // Highlights: one per line in the cell, or separated by "|".
            'highlights' => $get('highlights') === null ? null
                : implode("\n", array_filter(array_map('trim', preg_split('/\r\n|\r|\n|\|/', $get('highlights'))))),
            'description' => $this->richText($get('description'), false),
            'syllabus' => $this->richText($get('syllabus'), true),
            'is_featured' => $this->bool($get('is_featured'), false),
            'status' => $this->bool($get('status'), true),
            'sort_order' => $get('sort_order') === null ? 0 : (ctype_digit($get('sort_order')) ? (int) $get('sort_order') : $get('sort_order')),
        ];
    }

    private function mode(?string $value): ?string
    {
        if ($value === null) {
            return 'online';
        }
        $v = Str::lower($value);

        return match (true) {
            str_contains($v, 'hybrid'), str_contains($v, '+'), str_contains($v, 'both') => 'hybrid',
            str_contains($v, 'class'), str_contains($v, 'offline') => 'classroom',
            str_contains($v, 'online') => 'online',
            default => $value, // left as-is so validation reports it
        };
    }

    private function money(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $clean = preg_replace('/[₹,\s]|rs\.?|inr/i', '', $value);

        return is_numeric($clean) ? $clean : $value;
    }

    private function date(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        // Day-first formats first: that is how Excel saves dates in India.
        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'd.m.Y', 'd-M-Y', 'd M Y', 'j M Y', 'd/m/y', 'd-m-y', 'M d, Y'] as $format) {
            try {
                $date = Carbon::createFromFormat('!'.$format, $value);
            } catch (\Throwable) {
                continue;
            }
            // Round-trip check rejects overflow dates such as 31-02-2027.
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }

        return $value;
    }

    private function bool(?string $value, bool $default): bool|string
    {
        if ($value === null) {
            return $default;
        }

        return match (Str::lower($value)) {
            '1', 'yes', 'y', 'true', 'active', 'on' => true,
            '0', 'no', 'n', 'false', 'inactive', 'off' => false,
            default => $value,
        };
    }

    /** Plain text from a spreadsheet cell becomes simple HTML; cells that already hold HTML are kept. */
    private function richText(?string $value, bool $asList): ?string
    {
        if ($value === null) {
            return null;
        }
        if ($value !== strip_tags($value)) {
            return $value;
        }

        $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value)));
        if ($asList && count($lines) > 1) {
            return '<ol>'.implode('', array_map(fn ($l) => '<li>'.e(ltrim($l, "-*•0123456789. \t")).'</li>', $lines)).'</ol>';
        }

        return implode('', array_map(fn ($l) => '<p>'.e($l).'</p>', $lines));
    }

    private function toUtf8(string $value): string
    {
        return mb_check_encoding($value, 'UTF-8') ? $value : mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
    }
}
