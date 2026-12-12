/// YumTime: Ethiopian (Ge'ez) calendar and time conversion library.
library yumtime;

class GregorianDate {
  final int year;
  final int month;
  final int day;
  const GregorianDate(this.year, this.month, this.day);

  Map<String, int> toMap() => {'year': year, 'month': month, 'day': day};

  @override
  String toString() => 'GregorianDate($year-$month-$day)';

  @override
  bool operator ==(Object other) =>
      other is GregorianDate && other.year == year && other.month == month && other.day == day;

  @override
  int get hashCode => Object.hash(year, month, day);
}

class EthiopianDate {
  final int year;
  final int month;
  final int day;
  const EthiopianDate(this.year, this.month, this.day);

  Map<String, int> toMap() => {'year': year, 'month': month, 'day': day};

  @override
  String toString() => 'EthiopianDate($year-$month-$day)';

  @override
  bool operator ==(Object other) =>
      other is EthiopianDate && other.year == year && other.month == month && other.day == day;

  @override
  int get hashCode => Object.hash(year, month, day);
}

class EthiopianTime {
  final int hour;
  final int minute;
  final String period; // 'day' or 'night'
  const EthiopianTime(this.hour, this.minute, this.period);

  Map<String, Object> toMap() => {'hour': hour, 'minute': minute, 'period': period};

  @override
  String toString() => 'EthiopianTime($hour:$minute $period)';

  @override
  bool operator ==(Object other) =>
      other is EthiopianTime && other.hour == hour && other.minute == minute && other.period == period;

  @override
  int get hashCode => Object.hash(hour, minute, period);
}

class GregorianTime {
  final int hour;
  final int minute;
  const GregorianTime(this.hour, this.minute);

  Map<String, int> toMap() => {'hour': hour, 'minute': minute};

  @override
  String toString() => 'GregorianTime($hour:$minute)';

  @override
  bool operator ==(Object other) =>
      other is GregorianTime && other.hour == hour && other.minute == minute;

  @override
  int get hashCode => Object.hash(hour, minute);
}

class YumTime {
  static const int _ethiopianEpochOffset = 1724221;

  static const Map<String, List<String>> _monthNames = {
    'amharic': ['መስከረም', 'ጥቅምት', 'ኅዳር', 'ታህሳስ', 'ጥር', 'የካቲት', 'መጋቢት', 'ሚያዝያ', 'ግንቦት', 'ሰኔ', 'ሐምሌ', 'ነሐሴ', 'ጳጉሜ'],
    'english': ['Meskerem', 'Tikimt', 'Hidar', 'Tahsas', 'Tir', 'Yekatit', 'Megabit', 'Miazia', 'Ginbot', 'Sene', 'Hamle', 'Nehase', 'Pagume'],
    'tigrinya': ['መስከረም', 'ጥቕምቲ', 'ሕዳር', 'ታሕሳስ', 'ጥሪ', 'ለካቲት', 'መጋቢት', 'ሚያዝያ', 'ግንቦት', 'ሰነ', 'ሓምለ', 'ነሓሰ', 'ጳጉሜ'],
    'oromo': ['Fulbaana', 'Onkololeessa', 'Sadaasa', 'Muddee', 'Amajjii', 'Guraandhala', 'Bitooteessa', 'Elba', 'Caamsa', 'Waxabajjii', 'Adooleessa', 'Hagayya', 'Qaammee'],
  };

  static const Map<String, String> _languageAliases = {
    'am': 'amharic', 'amh': 'amharic', 'amharic': 'amharic',
    'en': 'english', 'eng': 'english', 'english': 'english',
    'ti': 'tigrinya', 'tir': 'tigrinya', 'tig': 'tigrinya', 'tigrigna': 'tigrinya', 'tigrinya': 'tigrinya',
    'om': 'oromo', 'orm': 'oromo', 'oromo': 'oromo', 'afaan oromo': 'oromo', 'afanoromo': 'oromo',
  };

  static String _normalizeLanguage(String lang) {
    final key = lang.trim().toLowerCase();
    final normalized = _languageAliases[key];
    if (normalized == null) {
      throw ArgumentError('Unsupported language: $lang. Supported languages: ${_monthNames.keys.join(', ')}');
    }
    return normalized;
  }

  static bool _isGregorianLeapYear(int year) {
    return (year % 4 == 0 && year % 100 != 0) || (year % 400 == 0);
  }

  static int _daysInGregorianMonth(int year, int month) {
    switch (month) {
      case 1:
      case 3:
      case 5:
      case 7:
      case 8:
      case 10:
      case 12:
        return 31;
      case 4:
      case 6:
      case 9:
      case 11:
        return 30;
      case 2:
        return _isGregorianLeapYear(year) ? 29 : 28;
      default:
        return -1;
    }
  }

  static int _gregorianToJdn(int year, int month, int day) {
    final a = (14 - month) ~/ 12;
    final y = year + 4800 - a;
    final m = month + 12 * a - 3;
    return day + ((153 * m + 2) ~/ 5) + 365 * y + (y ~/ 4) - (y ~/ 100) + (y ~/ 400) - 32045;
  }

  static GregorianDate _jdnToGregorian(int jdn) {
    final a = jdn + 32044;
    final b = (4 * a + 3) ~/ 146097;
    final c = a - (146097 * b) ~/ 4;
    final d = (4 * c + 3) ~/ 1461;
    final e = c - (1461 * d) ~/ 4;
    final m = (5 * e + 2) ~/ 153;
    final day = e - ((153 * m + 2) ~/ 5) + 1;
    final month = m + 3 - 12 * (m ~/ 10);
    final year = 100 * b + d - 4800 + (m ~/ 10);
    return GregorianDate(year, month, day);
  }

  static int _ethiopianToJdn(int year, int month, int day) {
    return _ethiopianEpochOffset - 1 + 365 * (year - 1) + (year ~/ 4) + 30 * (month - 1) + day;
  }

  static EthiopianDate _jdnToEthiopian(int jdn) {
    final n = jdn - _ethiopianEpochOffset;
    var year = (4 * n + 1463) ~/ 1461;
    var yearStart = 365 * (year - 1) + (year ~/ 4);
    var rem = n - yearStart;

    if (rem < 0) {
      year -= 1;
      yearStart = 365 * (year - 1) + (year ~/ 4);
      rem = n - yearStart;
    }

    final yearLength = isEthiopianLeapYear(year) ? 366 : 365;
    if (rem >= yearLength) {
      rem -= yearLength;
      year += 1;
    }

    final month = (rem ~/ 30) + 1;
    final day = (rem % 30) + 1;
    return EthiopianDate(year, month, day);
  }

  static void _validateGregorianDate(int year, int month, int day) {
    if (month < 1 || month > 12) {
      throw RangeError('Invalid Gregorian month: $month');
    }
    final maxDay = _daysInGregorianMonth(year, month);
    if (day < 1 || day > maxDay) {
      throw RangeError('Invalid Gregorian day: $day for $year-$month');
    }
  }

  static void _validateEthiopianDate(int year, int month, int day) {
    if (year < 1) {
      throw RangeError('Invalid Ethiopian year: $year');
    }
    if (month < 1 || month > 13) {
      throw RangeError('Invalid Ethiopian month: $month');
    }
    final maxDay = daysInEthiopianMonth(year, month);
    if (day < 1 || day > maxDay) {
      throw RangeError('Invalid Ethiopian day: $day for $year-$month');
    }
  }

  static bool isEthiopianLeapYear(int year) => year % 4 == 3;

  static int daysInEthiopianMonth(int year, int month) {
    if (month < 1 || month > 13) {
      throw RangeError('Invalid Ethiopian month: $month');
    }
    if (month <= 12) return 30;
    return isEthiopianLeapYear(year) ? 6 : 5;
  }

  static EthiopianDate toEthiopian(int year, int month, int day) {
    _validateGregorianDate(year, month, day);
    return _jdnToEthiopian(_gregorianToJdn(year, month, day));
  }

  static GregorianDate toGregorian(int year, int month, int day) {
    _validateEthiopianDate(year, month, day);
    return _jdnToGregorian(_ethiopianToJdn(year, month, day));
  }

  static EthiopianTime toEthiopianTime(int hour, int minute) {
    if (hour < 0 || hour > 23) throw RangeError('Invalid hour: $hour');
    if (minute < 0 || minute > 59) throw RangeError('Invalid minute: $minute');

    final period = (hour >= 6 && hour < 18) ? 'day' : 'night';
    var ethHour = ((hour - 6) % 12 + 12) % 12;
    if (ethHour == 0) ethHour = 12;
    return EthiopianTime(ethHour, minute, period);
  }

  static GregorianTime toGregorianTime(int hour, int minute, String period) {
    if (hour < 1 || hour > 12) throw RangeError('Invalid Ethiopian hour: $hour');
    if (minute < 0 || minute > 59) throw RangeError('Invalid minute: $minute');
    if (period != 'day' && period != 'night') {
      throw ArgumentError("Invalid period: $period. Expected 'day' or 'night'");
    }

    final baseHour = hour % 12;
    var gregorianHour = period == 'day' ? baseHour + 6 : baseHour + 18;
    if (gregorianHour >= 24) gregorianHour -= 24;
    return GregorianTime(gregorianHour, minute);
  }

  static List<String> getSupportedLanguages() => _monthNames.keys.toList();

  static String getMonthName(int month, [String lang = 'amharic']) {
    if (month < 1 || month > 13) throw RangeError('Invalid Ethiopian month: $month');
    final normalized = _normalizeLanguage(lang);
    return _monthNames[normalized]![month - 1];
  }

  static String formatEthiopian(EthiopianDate date, [String lang = 'amharic']) {
    _validateEthiopianDate(date.year, date.month, date.day);
    final monthName = getMonthName(date.month, lang);
    return '$monthName ${date.day} ${date.year}';
  }
}
