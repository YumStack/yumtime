<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/YumTime.php';

use YumStack\YumTime\YumTime;

$passed = 0;

function test(string $name, callable $fn): void
{
    global $passed;
    try {
        $fn();
        echo "PASS: {$name}\n";
        $passed++;
    } catch (Throwable $e) {
        echo "FAIL: {$name}\n";
        echo $e->getMessage() . "\n";
        exit(1);
    }
}

function assertSame(mixed $expected, mixed $actual): void
{
    if ($expected !== $actual) {
        throw new RuntimeException('Expected ' . var_export($expected, true) . ' got ' . var_export($actual, true));
    }
}

test('Gregorian to Ethiopian', function () {
    assertSame(['year' => 2019, 'month' => 4, 'day' => 2], YumTime::toEthiopian(2026, 12, 11));
});

test('Ethiopian to Gregorian', function () {
    assertSame(['year' => 2026, 'month' => 12, 'day' => 11], YumTime::toGregorian(2019, 4, 2));
});

test('Leap year and Pagume', function () {
    assertSame(true, YumTime::isEthiopianLeapYear(2019));
    assertSame(false, YumTime::isEthiopianLeapYear(2020));
    assertSame(6, YumTime::daysInEthiopianMonth(2019, 13));
    assertSame(5, YumTime::daysInEthiopianMonth(2020, 13));
});

test('Time conversion', function () {
    assertSame(['hour' => 9, 'minute' => 30, 'period' => 'day'], YumTime::toEthiopianTime(15, 30));
    assertSame(['hour' => 3, 'minute' => 30], YumTime::toGregorianTime(9, 30, 'night'));
});

test('Formatting and languages', function () {
    $date = ['year' => 2019, 'month' => 4, 'day' => 2];
    assertSame('ታህሳስ 2 2019', YumTime::formatEthiopian($date, 'amharic'));
    assertSame('Tahsas 2 2019', YumTime::formatEthiopian($date, 'english'));
    assertSame('ታሕሳስ 2 2019', YumTime::formatEthiopian($date, 'tigrinya'));
    assertSame('Muddee 2 2019', YumTime::formatEthiopian($date, 'oromo'));
    assertSame('Qaammee', YumTime::getMonthName(13, 'om'));
});

test('Invalid inputs', function () {
    foreach ([
        fn() => YumTime::toGregorian(2019, 14, 1),
        fn() => YumTime::toGregorian(2019, 13, 7),
        fn() => YumTime::toEthiopian(2026, 2, 30),
    ] as $fn) {
        $thrown = false;
        try { $fn(); } catch (Throwable $e) { $thrown = true; }
        if (!$thrown) throw new RuntimeException('Expected exception');
    }
});

echo "\nPassed: {$passed}\n";
