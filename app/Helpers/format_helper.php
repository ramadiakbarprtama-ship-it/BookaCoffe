<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(int|float|string|null $amount): string
    {
        return 'Rp' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('indo_day_short')) {
    function indo_day_short(int $dayOfWeek): string
    {
        $days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        return $days[$dayOfWeek] ?? '';
    }
}

if (! function_exists('format_datetime_id')) {
    function format_datetime_id(?string $datetime): string
    {
        if (! $datetime) {
            return '-';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return $datetime;
        }
        return date('d/m/Y H:i', $ts);
    }
}
