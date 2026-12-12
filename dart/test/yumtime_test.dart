import 'package:test/test.dart';
import 'package:yumtime/yumtime.dart';

void main() {
  test('Gregorian to Ethiopian', () {
    expect(YumTime.toEthiopian(2026, 12, 11), const EthiopianDate(2019, 4, 2));
  });

  test('Ethiopian to Gregorian', () {
    expect(YumTime.toGregorian(2019, 4, 2), const GregorianDate(2026, 12, 11));
  });

  test('Leap year and Pagume', () {
    expect(YumTime.isEthiopianLeapYear(2019), true);
    expect(YumTime.isEthiopianLeapYear(2020), false);
    expect(YumTime.daysInEthiopianMonth(2019, 13), 6);
    expect(YumTime.daysInEthiopianMonth(2020, 13), 5);
  });

  test('Time conversion', () {
    expect(YumTime.toEthiopianTime(15, 30), const EthiopianTime(9, 30, 'day'));
    expect(YumTime.toGregorianTime(9, 30, 'night'), const GregorianTime(3, 30));
  });

  test('Formatting and languages', () {
    const date = EthiopianDate(2019, 4, 2);
    expect(YumTime.formatEthiopian(date, 'amharic'), 'ታህሳስ 2 2019');
    expect(YumTime.formatEthiopian(date, 'english'), 'Tahsas 2 2019');
    expect(YumTime.formatEthiopian(date, 'tigrinya'), 'ታሕሳስ 2 2019');
    expect(YumTime.formatEthiopian(date, 'oromo'), 'Muddee 2 2019');
    expect(YumTime.getMonthName(13, 'om'), 'Qaammee');
  });

  test('Invalid inputs', () {
    expect(() => YumTime.toGregorian(2019, 14, 1), throwsRangeError);
    expect(() => YumTime.toEthiopian(2026, 2, 30), throwsRangeError);
  });
}
