<?php

use Carbon\CarbonInterface;

if (! function_exists('waktuWib')) {
    /**
     * Mengubah timestamp UTC menjadi waktu WIB untuk tampilan.
     */
    function waktuWib(?CarbonInterface $waktu, string $format = 'd-m-Y H:i'): string
    {
        return $waktu
            ? $waktu->copy()->setTimezone('Asia/Jakarta')->translatedFormat($format)
            : '-';
    }
}
