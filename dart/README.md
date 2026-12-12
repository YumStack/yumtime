# YumTime (Dart)

Dart implementation of **YumTime** by **YumStack Soft** — Ethiopian (Ge'ez) ↔ Gregorian calendar and time conversion.

## Install

Add to your `pubspec.yaml`:

```yaml
dependencies:
  yumtime: ^0.1.0
```

Then run:

```bash
dart pub get
```

## Usage

```dart
import 'package:yumtime/yumtime.dart';

void main() {
  final eth = YumTime.toEthiopian(2026, 12, 11);
  print(eth); // EthiopianDate(2019-4-2)

  final greg = YumTime.toGregorian(2019, 4, 2);
  print(greg); // GregorianDate(2026-12-11)

  final time = YumTime.toEthiopianTime(15, 30);
  print(time); // EthiopianTime(9:30 day)

  print(YumTime.formatEthiopian(const EthiopianDate(2019, 4, 2), 'amharic')); // ታህሳስ 2 2019
  print(YumTime.formatEthiopian(const EthiopianDate(2019, 4, 2), 'english')); // Tahsas 2 2019
}
```

## API

- `YumTime.toEthiopian(year, month, day)`
- `YumTime.toGregorian(year, month, day)`
- `YumTime.toEthiopianTime(hour, minute)`
- `YumTime.toGregorianTime(hour, minute, period)`
- `YumTime.isEthiopianLeapYear(year)`
- `YumTime.daysInEthiopianMonth(year, month)`
- `YumTime.getMonthName(month, [lang])`
- `YumTime.formatEthiopian(EthiopianDate date, [lang])`
- `YumTime.getSupportedLanguages()`

## License

MIT © 2026 YumStack Soft
