<?php

namespace App\Helpers;

class NumberHelper
{
    /**
     * Mengonversi angka biasa menjadi angka Romawi.
     *
     * @param  int  $number
     * @return string
     */
    public static function toRoman($number)
    {
        $map = [
            1000 => 'M', 900 => 'CM', 500 => 'D', 400 => 'CD',
            100 => 'C', 90 => 'XC', 50 => 'L', 40 => 'XL',
            10 => 'X', 9 => 'IX', 5 => 'V', 4 => 'IV',
            1 => 'I'
        ];

        $roman = '';
        foreach ($map as $value => $symbol) {
            while ($number >= $value) {
                $roman .= $symbol;
                $number -= $value;
            }
        }
        return $roman;
    }

        public static function toAlphabet($number)
    {
        $alphabet = '';
        while ($number > 0) {
            $number--;  // Mengurangi 1 agar A dimulai dari 1, bukan 0
            $alphabet = chr($number % 26 + 65) . $alphabet;
            $number = intdiv($number, 26);
        }
        return $alphabet;
    }
}
