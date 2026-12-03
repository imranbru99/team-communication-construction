# Amberyard

Amberyard's Team Communication Construction is the construction record: a customer, a job, a price, and the person who did the work.

![Dashboard of Amberyard](docs/screenshots/dashboard.svg)

Team Communication Construction is the construction desk Amberyard runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberyard
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0263`
- Three roles: owner, lead, and floor
- Sample rows that name Amberyard and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 363 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberyard uses Team Communication Construction to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0263`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberyard only.

## Books

### Team Communication Construction

Table `b0263_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Report date** (`report_on`, date)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Team Communication Construction record 1 · Amara Diallo Amberyard · Amberyard · 237.00
- Team Communication Construction record 2 · Chika Bello Amberyard · Amberyard · 261.00
- Team Communication Construction record 3 · Kwame Diallo Amberyard · Amberyard · 285.00
- Team Communication Construction record 4 · Amina Bello Amberyard · Amberyard · 309.00

### Accounts · Team Communication Construction

Table `b0263_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Reference** (`reference_code`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Team Communication Construction party 1 · Jelani Diallo Amberyard · Amberyard · 248.00
- Team Communication Construction party 2 · Zuri Bello Amberyard · Amberyard · 272.00
- Team Communication Construction party 3 · Kofi Diallo Amberyard · Amberyard · 296.00
- Team Communication Construction party 4 · Ayo Bello Amberyard · Amberyard · 320.00

### Money · Amberyard

Table `b0263_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Team Communication Construction cash 1 · Imani Diallo Amberyard · Amberyard · 259.00
- Team Communication Construction cash 2 · Thabo Bello Amberyard · Amberyard · 283.00
- Team Communication Construction cash 3 · Nia Diallo Amberyard · Amberyard · 307.00
- Team Communication Construction cash 4 · Sefu Bello Amberyard · Amberyard · 331.00

### Crew · Johannesburg

Table `b0263_crew`.

- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Team Communication Construction crew 1 · Amara Diallo Amberyard · Amberyard · 270.00
- Team Communication Construction crew 2 · Chika Bello Amberyard · Amberyard · 294.00
- Team Communication Construction crew 3 · Kwame Diallo Amberyard · Amberyard · 318.00
- Team Communication Construction crew 4 · Amina Bello Amberyard · Amberyard · 342.00

### Suppliers · Team Communication Construction

Table `b0263_supply`.

- **Item** (`item_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Team Communication Construction supply 1 · Jelani Diallo Amberyard · Amberyard · 281.00
- Team Communication Construction supply 2 · Zuri Bello Amberyard · Amberyard · 305.00
- Team Communication Construction supply 3 · Kofi Diallo Amberyard · Amberyard · 329.00
- Team Communication Construction supply 4 · Ayo Bello Amberyard · Amberyard · 353.00

### Diary · Amberyard

Table `b0263_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Team Communication Construction diary 1 · Imani Diallo Amberyard · Amberyard · 292.00
- Team Communication Construction diary 2 · Thabo Bello Amberyard · Amberyard · 316.00
- Team Communication Construction diary 3 · Nia Diallo Amberyard · Amberyard · 340.00
- Team Communication Construction diary 4 · Sefu Bello Amberyard · Amberyard · 364.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberyard Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Amberyard | manager@team-communication-construction.test | password | Money, crew, and suppliers |
| Chika Bello Amberyard | staff@team-communication-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Team Communication Construction**. The first sample already there is “Team Communication Construction record 1 · Amara Diallo Amberyard · Amberyard”.
3. The lead checks **Money · Amberyard** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Team Communication Construction**.
5. The day closes with a line on **Diary · Amberyard**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberyard uses it for the desk assistant: draft a reply, summarize **Diary · Amberyard**, or turn a construction note into a customer message in the language of South Africa.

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

Amberyard uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `AMBE-0263`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Team Communication Construction stay readable in the local script. A post, a knowledge article, or a record title from **Team Communication Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberyard in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

