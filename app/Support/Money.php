<?php

namespace App\Support;

class Money
{
    /**
     * Format an amount as Indian Rupees with Indian digit grouping: ₹1,05,000 or ₹2,961.40.
     * Paise are shown only when the amount is not a whole number.
     */
    public static function inr(float|int|string|null $amount): string
    {
        $amount = round((float) $amount, 2);
        $negative = $amount < 0;
        $amount = abs($amount);

        $rupees = (string) (int) floor($amount);
        $paise = (int) round(($amount - floor($amount)) * 100);

        // Indian grouping: last three digits, then groups of two.
        if (strlen($rupees) > 3) {
            $last3 = substr($rupees, -3);
            $rest = substr($rupees, 0, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $rupees = $rest.','.$last3;
        }

        $formatted = '₹'.$rupees.($paise ? '.'.str_pad((string) $paise, 2, '0', STR_PAD_LEFT) : '');

        return $negative ? '-'.$formatted : $formatted;
    }
}
