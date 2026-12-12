# YumTime — JavaScript Example

A modern JavaScript example for integrating **[YumTime](https://www.npmjs.com/package/yumtime)** by **YumStack Soft**.

YumTime converts dates and time between the **Gregorian** and **Ethiopian (Ge'ez)** calendars, with support for Amharic, English, Tigrinya, and Afaan Oromo.

---

## ✨ What this example includes

- ✅ Node.js example (`example.mjs`)
- ✅ Colorful browser demo (`index.html`)
- ✅ npm install setup
- ✅ Date + time conversion examples
- ✅ Multi-language formatting (Amharic, English, Tigrinya, Afaan Oromo)

---

## 📦 Install

```bash
npm install yumtime
```

Or clone this repo and install dependencies in this folder:

```bash
cd YumStack/YumTime/javascript
npm install
```

---

## 🚀 Run (Node.js)

```bash
npm start
```

This runs:

```bash
node example.mjs
```

---

## 🌐 Run (Browser demo)

Open `index.html` directly, or serve the folder locally:

```bash
npx serve .
```

Then open the local URL shown in your terminal.

> The browser demo imports `yumtime` from `esm.sh` for quick testing.

---

## 🔌 API Integration (JavaScript)

```js
import {
  toEthiopian,
  toGregorian,
  toEthiopianTime,
  toGregorianTime,
  formatEthiopian
} from 'yumtime';

// Gregorian -> Ethiopian
const eth = toEthiopian(2026, 12, 11);
console.log(eth); // { year: 2019, month: 4, day: 2 }

// Ethiopian -> Gregorian
console.log(toGregorian(2019, 4, 2)); // { year: 2026, month: 12, day: 11 }

// Time conversion
console.log(toEthiopianTime(15, 30)); // { hour: 9, minute: 30, period: 'day' }
console.log(toGregorianTime(9, 30, 'night')); // { hour: 3, minute: 30 }

// Multi-language formatting
console.log(formatEthiopian(eth, 'amharic'));  // ታህሳስ 2 2019
console.log(formatEthiopian(eth, 'english'));  // Tahsas 2 2019
console.log(formatEthiopian(eth, 'tigrinya')); // ታሕሳስ 2 2019
console.log(formatEthiopian(eth, 'oromo'));    // Muddee 2 2019
```

---

## 🧠 API Quick Reference

| Function | Purpose |
|---|---|
| `toEthiopian(y, m, d)` | Convert Gregorian date → Ethiopian date |
| `toGregorian(y, m, d)` | Convert Ethiopian date → Gregorian date |
| `toEthiopianTime(hour, minute)` | Convert Gregorian 24h time → Ethiopian time |
| `toGregorianTime(hour, minute, period)` | Convert Ethiopian time → Gregorian 24h time |
| `formatEthiopian(date, lang)` | Format Ethiopian date in selected language |
| `getSupportedLanguages()` | List supported languages |

---

## 📁 Files

```text
javascript/
├── README.md
├── package.json
├── example.mjs
└── index.html
```

---

## License

MIT © 2026 YumStack Soft
