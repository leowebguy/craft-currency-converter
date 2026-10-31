# Currency Converter for Craft CMS

Craft plugin to convert currency using API & local storage.

---

## Requirements

This plugin requires:
- **Craft CMS**: `^5.0.0`
- **PHP**: `^8.2 || ^8.3 || ^8.4 || ^8.5`

---

## Installation

Open your terminal and go to your Craft project:

```bash
cd /path/to/project
```

Then tell Composer to load the plugin:

```bash
composer require leowebguy/craft-currency-converter -w
```

In the Control Panel, go to **Settings** → **Plugins** and click the **Install** button for Currency Converter.

---

## Configuration

1. Go to [RapidAPI Currency Converter](https://rapidapi.com/natkapral/api/currency-converter5) and obtain your API Key.
2. In the Control Panel, go to **Settings** → **Currency Converter** and paste your API Key.
3. Alternatively, define an environment variable in your `.env` file:
   ```dotenv
   CC_KEY=aaa123bbb234
   ```
   And reference it in the plugin settings as `$CC_KEY`.
4. Choose your preferred cache duration (1 to 24 hours). Rates are stored in Craft's storage folder (`storage/currency/`) to minimize API requests.

![screenshot1](resources/screenshot1.jpg)

---

## Usage

The plugin exposes currency conversion helper methods via Twig:

```twig
{# Passing dynamic entry field value #}
{% set amount = craft.entries.section('mySection').one().numberField %}
{{ craft.currency.conversion('USD', 'EUR', amount) }}
```

```twig
{# Passing an integer or float #}
{{ craft.currency.conversion('USD', 'EUR', 23.50) }}
```

```twig
{# Passing a numeric string #}
{{ craft.currency.conversion('USD', 'EUR', '23') }}
```

---

## Development & Testing

```bash
# Run PHPStan static analysis (Level 8)
composer phpstan

# Run PSR-12 code style check
composer pint-test

# Auto-fix code style issues
composer pint

# Run Rector Craft 5 migration checks
composer rector
```

---

## License

MIT License. See [LICENSE.md](LICENSE.md) for details.
