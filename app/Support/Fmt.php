<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Formatarea sumelor, datelor și lunilor după limba curentă (spec 3.10).
 *
 * | Element            | Română               | Engleză             |
 * | Format dată        | 14.11.2026           | 11/14/2026          |
 * | Separator zecimal  | 1.250,50             | 1,250.50            |
 * | Monedă             | 1.250,50 lei         | RON 1,250.50        |
 */
class Fmt
{
    public static function isEnglish(): bool
    {
        return app()->getLocale() === 'en';
    }

    /** Sumă în lei, cu 2 zecimale (spec 3.1). Sumele negative primesc semnul minus. */
    public static function money(float|string|null $value): string
    {
        $value = (float) $value;
        $sign = $value < 0 ? '-' : '';
        $abs = abs($value);

        return self::isEnglish()
            ? $sign.'RON '.number_format($abs, 2, '.', ',')
            : $sign.number_format($abs, 2, ',', '.').' lei';
    }

    /** Procent cu numărul de zecimale dat (implicit 1). */
    public static function percent(float $value, int $decimals = 1): string
    {
        return self::isEnglish()
            ? number_format($value, $decimals, '.', ',').'%'
            : number_format($value, $decimals, ',', '.').'%';
    }

    /** Dată calendaristică: zz.ll.aaaa în română, mm/dd/yyyy în engleză. */
    public static function date($date): string
    {
        $c = $date instanceof Carbon ? $date : Carbon::parse($date);

        return $c->format(self::isEnglish() ? 'm/d/Y' : 'd.m.Y');
    }

    /** Numele lunii (1–12) în limba curentă. */
    public static function monthName(int $month): string
    {
        return __('app.months.'.$month);
    }

    /** „Decembrie 2026” / „December 2026” pentru o lună în format AAAA-LL. */
    public static function monthLabel(string $ym): string
    {
        [$y, $m] = array_map('intval', explode('-', $ym));

        return self::monthName($m).' '.$y;
    }

    /** Prima și ultima zi (AAAA-LL-ZZ) a unei luni în format AAAA-LL. */
    public static function monthRange(string $ym): array
    {
        $start = Carbon::createFromFormat('Y-m-d', $ym.'-01')->startOfDay();

        return [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()];
    }

    /** Validează o lună AAAA-LL; întoarce luna curentă dacă valoarea lipsește sau e greșită. */
    public static function monthOrCurrent(?string $year, ?string $month): string
    {
        $y = (int) $year;
        $m = (int) $month;
        if ($y >= 2000 && $y <= 2100 && $m >= 1 && $m <= 12) {
            return sprintf('%04d-%02d', $y, $m);
        }

        return now()->format('Y-m');
    }
}
