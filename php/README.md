# YumTime (PHP)

PHP implementation of **YumTime** by **YumStack Soft** — Ethiopian (Ge'ez) ↔ Gregorian calendar and time conversion.

## Install (Composer)

```bash
composer require yumstack/yumtime
```

> If the package is not on Packagist yet, you can install it from the GitHub repository by adding a VCS repository entry in your `composer.json`.

## Usage

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use YumStack\YumTime\YumTime;

$eth = YumTime::toEthiopian(2026, 12, 11);
// ['year' => 2019, 'month' => 4, 'day' => 2]

$greg = YumTime::toGregorian(2019, 4, 2);
// ['year' => 2026, 'month' => 12, 'day' => 11]

$time = YumTime::toEthiopianTime(15, 30);
// ['hour' => 9, 'minute' => 30, 'period' => 'day']

echo YumTime::formatEthiopian($eth, 'amharic'); // ታህሳስ 2 2019
echo YumTime::formatEthiopian($eth, 'english'); // Tahsas 2 2019
```

## API

- `YumTime::toEthiopian($year, $month, $day)`
- `YumTime::toGregorian($year, $month, $day)`
- `YumTime::toEthiopianTime($hour, $minute)`
- `YumTime::toGregorianTime($hour, $minute, $period)`
- `YumTime::isEthiopianLeapYear($year)`
- `YumTime::daysInEthiopianMonth($year, $month)`
- `YumTime::getMonthName($month, $lang = 'amharic')`
- `YumTime::formatEthiopian(['year'=>..., 'month'=>..., 'day'=>...], $lang = 'amharic')`
- `YumTime::getSupportedLanguages()`

Languages: `amharic` (`am`), `english` (`en`), `tigrinya` (`ti`), `oromo` (`om`).

## Test

```bash
php tests/YumTimeTest.php
```

## License

MIT © 2026 YumStack Soft
