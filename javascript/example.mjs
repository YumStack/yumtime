import {
  toEthiopian,
  toGregorian,
  toEthiopianTime,
  toGregorianTime,
  formatEthiopian,
  getSupportedLanguages,
  today
} from 'yumtime';

console.log('=== YumTime JavaScript Example ===\n');

const gregorian = { year: 2026, month: 12, day: 11 };
const ethiopian = toEthiopian(gregorian.year, gregorian.month, gregorian.day);

console.log('Gregorian -> Ethiopian');
console.log(`${gregorian.year}-${gregorian.month}-${gregorian.day} =>`, ethiopian);

console.log('\nEthiopian -> Gregorian');
console.log(`2019-4-2 =>`, toGregorian(2019, 4, 2));

console.log('\nTime conversion');
console.log('15:30 Gregorian =>', toEthiopianTime(15, 30));
console.log('9:30 night Ethiopian =>', toGregorianTime(9, 30, 'night'));

console.log('\nFormatted languages');
for (const lang of getSupportedLanguages()) {
  console.log(`- ${lang}: ${formatEthiopian(ethiopian, lang)}`);
}

console.log('\nToday (local date) as Ethiopian');
console.log(today());
