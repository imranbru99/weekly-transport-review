# Swiftline

Swiftline keeps Weekly Transport Review on one screen so a transport team in Berlin can see jobs, stock, and cash together.

![Dashboard of Swiftline](docs/screenshots/dashboard.svg)

Weekly Transport Review is the transport desk Swiftline runs in Berlin, Germany. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as MwSt at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swiftline
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0475`
- Three roles: owner, lead, and floor
- Sample rows that name Swiftline and are not the rows of another app
- Chat on the public site
- Germany profile: EUR, MwSt 19%, timezone Europe/Berlin, locale de_DE, address 575 Friedrichstrasse
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swiftline uses Weekly Transport Review to keep the day's work in Berlin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MwSt, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0475`

This copy is seeded for Germany (EUR, MwSt 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swiftline only.

## Books

### Weekly Transport Review

Table `b0475_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Weekly Transport Review record 1 · Elena Silva Swiftline · Swiftline · 4265.00
- Weekly Transport Review record 2 · Jonas Horvat Swiftline · Swiftline · 4289.00
- Weekly Transport Review record 3 · Ines Silva Swiftline · Swiftline · 4313.00
- Weekly Transport Review record 4 · Hugo Horvat Swiftline · Swiftline · 4337.00

### Accounts · Weekly Transport Review

Table `b0475_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Weekly Transport Review party 1 · Greta Silva Swiftline · Swiftline · 4276.00
- Weekly Transport Review party 2 · Luca Horvat Swiftline · Swiftline · 4300.00
- Weekly Transport Review party 3 · Freya Silva Swiftline · Swiftline · 4324.00
- Weekly Transport Review party 4 · Mateo Horvat Swiftline · Swiftline · 4348.00

### Money · Swiftline

Table `b0475_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Weekly Transport Review cash 1 · Clara Silva Swiftline · Swiftline · 4287.00
- Weekly Transport Review cash 2 · Soren Horvat Swiftline · Swiftline · 4311.00
- Weekly Transport Review cash 3 · Petra Silva Swiftline · Swiftline · 4335.00
- Weekly Transport Review cash 4 · Nolan Horvat Swiftline · Swiftline · 4359.00

### Crew · Berlin

Table `b0475_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Weekly Transport Review crew 1 · Elena Silva Swiftline · Swiftline · 4298.00
- Weekly Transport Review crew 2 · Jonas Horvat Swiftline · Swiftline · 4322.00
- Weekly Transport Review crew 3 · Ines Silva Swiftline · Swiftline · 4346.00
- Weekly Transport Review crew 4 · Hugo Horvat Swiftline · Swiftline · 4370.00

### Suppliers · Weekly Transport Review

Table `b0475_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Weekly Transport Review supply 1 · Greta Silva Swiftline · Swiftline · 4309.00
- Weekly Transport Review supply 2 · Luca Horvat Swiftline · Swiftline · 4333.00
- Weekly Transport Review supply 3 · Freya Silva Swiftline · Swiftline · 4357.00
- Weekly Transport Review supply 4 · Mateo Horvat Swiftline · Swiftline · 4381.00

### Diary · Swiftline

Table `b0475_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Weekly Transport Review diary 1 · Clara Silva Swiftline · Swiftline · 4320.00
- Weekly Transport Review diary 2 · Soren Horvat Swiftline · Swiftline · 4344.00
- Weekly Transport Review diary 3 · Petra Silva Swiftline · Swiftline · 4368.00
- Weekly Transport Review diary 4 · Nolan Horvat Swiftline · Swiftline · 4392.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swiftline Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Swiftline | manager@weekly-transport-review.test | password | Money, crew, and suppliers |
| Jonas Horvat Swiftline | staff@weekly-transport-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly Transport Review**. The first sample already there is “Weekly Transport Review record 1 · Elena Silva Swiftline · Swiftline”.
3. The lead checks **Money · Swiftline** and marks what was paid.
4. Crew changes go on **Crew · Berlin**. Supplier changes go on **Suppliers · Weekly Transport Review**.
5. The day closes with a line on **Diary · Swiftline**.
6. Settings is where the owner changes the logo, the Germany tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swiftline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swiftline uses it for the desk assistant: draft a reply, summarize **Diary · Swiftline**, or turn a transport note into a customer message in the language of Germany.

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

Swiftline uses it when a EUR document has to print in the script Berlin actually uses. An invoice prefix `SWIF-0475`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly Transport Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly Transport Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swiftline in Berlin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Germany and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

