<?php

declare(strict_types=1);

namespace YumStack\YumTime;

use InvalidArgumentException;

final class YumTime
{
    private const ETHIOPIAN_EPOCH_OFFSET = 1724221;

    /** @var array<string, list<string>> */
    private const MONTH_NAMES = [
        'amharic' => ['መስከረም', 'ጥቅምት', 'ኅዳር', 'ታህሳስ', 'ጥር', 'የካቲት', 'መጋቢት', 'ሚያዝያ', 'ግንቦት', 'ሰኔ', 'ሐምሌ', 'ነሐሴ', 'ጳጉሜ'],
        'english' => ['Meskerem', 'Tikimt', 'Hidar', 'Tahsas', 'Tir', 'Yekatit', 'Megabit', 'Miazia', 'Ginbot', 'Sene', 'Hamle', 'Nehase', 'Pagume'],
        'tigrinya' => ['መስከረም', 'ጥቕምቲ', 'ሕዳር', 'ታሕሳስ', 'ጥሪ', 'ለካቲት', 'መጋቢት', 'ሚያዝያ', 'ግንቦት', 'ሰነ', 'ሓምለ', 'ነሓሰ', 'ጳጉሜ'],
        'oromo' => ['Fulbaana', 'Onkololeessa', 'Sadaasa', 'Muddee', 'Amajjii', 'Guraandhala', 'Bitooteessa', 'Elba', 'Caamsa', 'Waxabajjii', 'Adooleessa', 'Hagayya', 'Qaammee'],
    ];

    /** @var array<string, string> */
    private const LANGUAGE_ALIASES = [
        'am' => 'amharic', 'amh' => 'amharic', 'amharic' => 'amharic',
        'en' => 'english', 'eng' => 'english', 'english' => 'english',
        'ti' => 'tigrinya', 'tir' => 'tigrinya', 'tig' => 'tigrinya', 'tigrigna' => 'tigrinya', 'tigrinya' => 'tigrinya',
        'om' => 'oromo', 'orm' => 'oromo', 'oromo' => 'oromo', 'afaan oromo' => 'oromo', 'afanoromo' => 'oromo',
    ];

    private static function normalizeLanguage(string $lang): string
    {
        $key = strtolower(trim($lang));
        if (!isset(self::LANGUAGE_ALIASES[$key])) {
            throw new InvalidArgumentException("Unsupported language: {$lang}. Supported languages: " . implode(', ', array_keys(self::MONTH_NAMES)));
        }
        return self::LANGUAGE_ALIASES[$key];
    }

    private static function assertInt(mixed $value, string $name): void
    {
        if (!is_int($value)) {
            throw new InvalidArgumentException("{$name} must be an integer");
        }
    }

    private static function isGregorianLeapYear(int $year): bool
    {
        return ($year % 4 === 0 && $year % 100 !== 0) || ($year % 400 === 0);
    }

    private static function daysInGregorianMonth(int $year, int $month): int
    {
        return match ($month) {
            1, 3, 5, 7, 8, 10, 12 => 31,
            4, 6, 9, 11 => 30,
            2 => self::isGregorianLeapYear($year) ? 29 : 28,
            default => -1,
        };
    }

    private static function gregorianToJdn(int $year, int $month, int $day): int
    {
        $a = intdiv(14 - $month, 12);
        $y = $year + 4800 - $a;
        $m = $month + 12 * $a - 3;
        return $day
            + intdiv(153 * $m + 2, 5)
            + 365 * $y
            + intdiv($y, 4)
            - intdiv($y, 100)
            + intdiv($y, 400)
            - 32045;
    }

    /** @return array{year:int,month:int,day:int} */
    private static function jdnToGregorian(int $jdn): array
    {
        $a = $jdn + 32044;
        $b = intdiv(4 * $a + 3, 146097);
        $c = $a - intdiv(146097 * $b, 4);
        $d = intdiv(4 * $c + 3, 1461);
        $e = $c - intdiv(1461 * $d, 4);
        $m = intdiv(5 * $e + 2, 153);

        $day = $e - intdiv(153 * $m + 2, 5) + 1;
        $month = $m + 3 - 12 * intdiv($m, 10);
        $year = 100 * $b + $d - 4800 + intdiv($m, 10);

        return ['year' => $year, 'month' => $month, 'day' => $day];
    }

    private static function ethiopianToJdn(int $year, int $month, int $day): int
    {
        return self::ETHIOPIAN_EPOCH_OFFSET - 1 + 365 * ($year - 1) + intdiv($year, 4) + 30 * ($month - 1) + $day;
    }

    /** @return array{year:int,month:int,day:int} */
    private static function jdnToEthiopian(int $jdn): array
    {
        $n = $jdn - self::ETHIOPIAN_EPOCH_OFFSET;
        $year = intdiv(4 * $n + 1463, 1461);
        $yearStart = 365 * ($year - 1) + intdiv($year, 4);
        $rem = $n - $yearStart;

        if ($rem < 0) {
            $year -= 1;
            $yearStart = 365 * ($year - 1) + intdiv($year, 4);
            $rem = $n - $yearStart;
        }

        $yearLength = self::isEthiopianLeapYear($year) ? 366 : 365;
        if ($rem >= $yearLength) {
            $rem -= $yearLength;
            $year += 1;
        }

        $month = intdiv($rem, 30) + 1;
        $day = ($rem % 30) + 1;
        return ['year' => $year, 'month' => $month, 'day' => $day];
    }

    private static function validateGregorianDate(mixed $year, mixed $month, mixed $day): void
    {
        self::assertInt($year, 'year');
        self::assertInt($month, 'month');
        self::assertInt($day, 'day');
        if ($month < 1 || $month > 12) {
            throw new InvalidArgumentException("Invalid Gregorian month: {$month}");
        }
        $maxDay = self::daysInGregorianMonth($year, $month);
        if ($day < 1 || $day > $maxDay) {
            throw new InvalidArgumentException("Invalid Gregorian day: {$day} for {$year}-{$month}");
        }
    }

    private static function validateEthiopianDate(mixed $year, mixed $month, mixed $day): void
    {
        self::assertInt($year, 'year');
        self::assertInt($month, 'month');
        self::assertInt($day, 'day');
        if ($year < 1) {
            throw new InvalidArgumentException("Invalid Ethiopian year: {$year}");
        }
        if ($month < 1 || $month > 13) {
            throw new InvalidArgumentException("Invalid Ethiopian month: {$month}");
        }
        $maxDay = self::daysInEthiopianMonth($year, $month);
        if ($day < 1 || $day > $maxDay) {
            throw new InvalidArgumentException("Invalid Ethiopian day: {$day} for {$year}-{$month}");
        }
    }

    public static function isEthiopianLeapYear(mixed $year): bool
    {
        self::assertInt($year, 'year');
        return $year % 4 === 3;
    }

    public static function daysInEthiopianMonth(mixed $year, mixed $month): int
    {
        self::assertInt($year, 'year');
        self::assertInt($month, 'month');
        if ($month < 1 || $month > 13) {
            throw new InvalidArgumentException("Invalid Ethiopian month: {$month}");
        }
        if ($month <= 12) {
            return 30;
        }
        return self::isEthiopianLeapYear($year) ? 6 : 5;
    }

    /** @return array{year:int,month:int,day:int} */
    public static function toEthiopian(mixed $year, mixed $month, mixed $day): array
    {
        self::validateGregorianDate($year, $month, $day);
        return self::jdnToEthiopian(self::gregorianToJdn($year, $month, $day));
    }

    /** @return array{year:int,month:int,day:int} */
    public static function toGregorian(mixed $year, mixed $month, mixed $day): array
    {
        self::validateEthiopianDate($year, $month, $day);
        return self::jdnToGregorian(self::ethiopianToJdn($year, $month, $day));
    }

    /** @return array{hour:int,minute:int,period:string} */
    public static function toEthiopianTime(mixed $hour, mixed $minute): array
    {
        self::assertInt($hour, 'hour');
        self::assertInt($minute, 'minute');
        if ($hour < 0 || $hour > 23) {
            throw new InvalidArgumentException("Invalid hour: {$hour}");
        }
        if ($minute < 0 || $minute > 59) {
            throw new InvalidArgumentException("Invalid minute: {$minute}");
        }

        $period = ($hour >= 6 && $hour < 18) ? 'day' : 'night';
        $ethHour = (($hour - 6) % 12 + 12) % 12;
        if ($ethHour === 0) {
            $ethHour = 12;
        }
        return ['hour' => $ethHour, 'minute' => $minute, 'period' => $period];
    }

    /** @return array{hour:int,minute:int} */
    public static function toGregorianTime(mixed $hour, mixed $minute, string $period): array
    {
        self::assertInt($hour, 'hour');
        self::assertInt($minute, 'minute');
        if ($hour < 1 || $hour > 12) {
            throw new InvalidArgumentException("Invalid Ethiopian hour: {$hour}");
        }
        if ($minute < 0 || $minute > 59) {
            throw new InvalidArgumentException("Invalid minute: {$minute}");
        }
        if ($period !== 'day' && $period !== 'night') {
            throw new InvalidArgumentException("Invalid period: {$period}. Expected 'day' or 'night'");
        }

        $baseHour = $hour % 12;
        $gregorianHour = $period === 'day' ? $baseHour + 6 : $baseHour + 18;
        if ($gregorianHour >= 24) {
            $gregorianHour -= 24;
        }
        return ['hour' => $gregorianHour, 'minute' => $minute];
    }

    /** @return list<string> */
    public static function getSupportedLanguages(): array
    {
        return array_keys(self::MONTH_NAMES);
    }

    public static function getMonthName(mixed $month, string $lang = 'amharic'): string
    {
        self::assertInt($month, 'month');
        if ($month < 1 || $month > 13) {
            throw new InvalidArgumentException("Invalid Ethiopian month: {$month}");
        }
        $normalized = self::normalizeLanguage($lang);
        return self::MONTH_NAMES[$normalized][$month - 1];
    }

    /** @param array{year:int,month:int,day:int} $date */
    public static function formatEthiopian(array $date, string $lang = 'amharic'): string
    {
        if (!isset($date['year'], $date['month'], $date['day'])) {
            throw new InvalidArgumentException('date must be an array with year, month, and day');
        }
        self::validateEthiopianDate($date['year'], $date['month'], $date['day']);
        $monthName = self::getMonthName($date['month'], $lang);
        return $monthName . ' ' . $date['day'] . ' ' . $date['year'];
    }
}
