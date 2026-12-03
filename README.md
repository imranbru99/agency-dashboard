# Fieldfield

In Dublin, Fieldfield runs Agency Dashboard as the daily book of the office, from the first quote to the paid invoice.

![Dashboard of Fieldfield](docs/screenshots/dashboard.svg)

Agency Dashboard is the professional services desk Fieldfield runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldfield
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0658`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldfield and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 758 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldfield uses Agency Dashboard to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0658`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldfield only.

## Books

### Agency Dashboard

Table `b0658_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Billable** (`billable`, bool)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Agency Dashboard record 1 · Elena Lind Fieldfield · Fieldfield · 2942.00
- Agency Dashboard record 2 · Jonas Keller Fieldfield · Fieldfield · 2966.00
- Agency Dashboard record 3 · Ines Lind Fieldfield · Fieldfield · 2990.00
- Agency Dashboard record 4 · Hugo Keller Fieldfield · Fieldfield · 3014.00

### Accounts · Agency Dashboard

Table `b0658_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Agency Dashboard party 1 · Greta Lind Fieldfield · Fieldfield · 2953.00
- Agency Dashboard party 2 · Luca Keller Fieldfield · Fieldfield · 2977.00
- Agency Dashboard party 3 · Freya Lind Fieldfield · Fieldfield · 3001.00
- Agency Dashboard party 4 · Mateo Keller Fieldfield · Fieldfield · 3025.00

### Money · Fieldfield

Table `b0658_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Agency Dashboard cash 1 · Clara Lind Fieldfield · Fieldfield · 2964.00
- Agency Dashboard cash 2 · Soren Keller Fieldfield · Fieldfield · 2988.00
- Agency Dashboard cash 3 · Petra Lind Fieldfield · Fieldfield · 3012.00
- Agency Dashboard cash 4 · Nolan Keller Fieldfield · Fieldfield · 3036.00

### Crew · Dublin

Table `b0658_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Agency Dashboard crew 1 · Elena Lind Fieldfield · Fieldfield · 2975.00
- Agency Dashboard crew 2 · Jonas Keller Fieldfield · Fieldfield · 2999.00
- Agency Dashboard crew 3 · Ines Lind Fieldfield · Fieldfield · 3023.00
- Agency Dashboard crew 4 · Hugo Keller Fieldfield · Fieldfield · 3047.00

### Suppliers · Agency Dashboard

Table `b0658_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Agency Dashboard supply 1 · Greta Lind Fieldfield · Fieldfield · 2986.00
- Agency Dashboard supply 2 · Luca Keller Fieldfield · Fieldfield · 3010.00
- Agency Dashboard supply 3 · Freya Lind Fieldfield · Fieldfield · 3034.00
- Agency Dashboard supply 4 · Mateo Keller Fieldfield · Fieldfield · 3058.00

### Diary · Fieldfield

Table `b0658_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Agency Dashboard diary 1 · Clara Lind Fieldfield · Fieldfield · 2997.00
- Agency Dashboard diary 2 · Soren Keller Fieldfield · Fieldfield · 3021.00
- Agency Dashboard diary 3 · Petra Lind Fieldfield · Fieldfield · 3045.00
- Agency Dashboard diary 4 · Nolan Keller Fieldfield · Fieldfield · 3069.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldfield Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Fieldfield | manager@agency-dashboard.test | password | Money, crew, and suppliers |
| Jonas Keller Fieldfield | staff@agency-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Agency Dashboard**. The first sample already there is “Agency Dashboard record 1 · Elena Lind Fieldfield · Fieldfield”.
3. The lead checks **Money · Fieldfield** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Agency Dashboard**.
5. The day closes with a line on **Diary · Fieldfield**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldfield uses it for the desk assistant: draft a reply, summarize **Diary · Fieldfield**, or turn a professional services note into a customer message in the language of Ireland.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Fieldfield uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `FIEL-0658`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Agency Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Agency Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldfield in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

