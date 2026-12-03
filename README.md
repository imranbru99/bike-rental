# Crownhall

Crownhall's Bike Rental is the local business record: a customer, a job, a price, and the person who did the work.

![Dashboard of Crownhall](docs/screenshots/dashboard.svg)

Bike Rental is the local business desk Crownhall runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crownhall
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0879`
- Three roles: owner, lead, and floor
- Sample rows that name Crownhall and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 979 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crownhall uses Bike Rental to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0879`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crownhall only.

## Books

### Bike Rental

Table `b0879_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Desk note** (`desk_note`, text)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Bike Rental record 1 · Amina Begum Crownhall · Crownhall · 2341.00
- Bike Rental record 2 · Yusuf Islam Crownhall · Crownhall · 2365.00
- Bike Rental record 3 · Noor Begum Crownhall · Crownhall · 2389.00
- Bike Rental record 4 · Farid Islam Crownhall · Crownhall · 2413.00

### Accounts · Bike Rental

Table `b0879_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Opened** (`opened_on`, date)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Bike Rental party 1 · Hana Begum Crownhall · Crownhall · 2352.00
- Bike Rental party 2 · Imran Islam Crownhall · Crownhall · 2376.00
- Bike Rental party 3 · Sadia Begum Crownhall · Crownhall · 2400.00
- Bike Rental party 4 · Rahim Islam Crownhall · Crownhall · 2424.00

### Money · Crownhall

Table `b0879_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Bike Rental cash 1 · Lamia Begum Crownhall · Crownhall · 2363.00
- Bike Rental cash 2 · Kabir Islam Crownhall · Crownhall · 2387.00
- Bike Rental cash 3 · Nusrat Begum Crownhall · Crownhall · 2411.00
- Bike Rental cash 4 · Tariq Islam Crownhall · Crownhall · 2435.00

### Crew · Colombo

Table `b0879_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Bike Rental crew 1 · Amina Begum Crownhall · Crownhall · 2374.00
- Bike Rental crew 2 · Yusuf Islam Crownhall · Crownhall · 2398.00
- Bike Rental crew 3 · Noor Begum Crownhall · Crownhall · 2422.00
- Bike Rental crew 4 · Farid Islam Crownhall · Crownhall · 2446.00

### Suppliers · Bike Rental

Table `b0879_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Bike Rental supply 1 · Hana Begum Crownhall · Crownhall · 2385.00
- Bike Rental supply 2 · Imran Islam Crownhall · Crownhall · 2409.00
- Bike Rental supply 3 · Sadia Begum Crownhall · Crownhall · 2433.00
- Bike Rental supply 4 · Rahim Islam Crownhall · Crownhall · 2457.00

### Diary · Crownhall

Table `b0879_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Bike Rental diary 1 · Lamia Begum Crownhall · Crownhall · 2396.00
- Bike Rental diary 2 · Kabir Islam Crownhall · Crownhall · 2420.00
- Bike Rental diary 3 · Nusrat Begum Crownhall · Crownhall · 2444.00
- Bike Rental diary 4 · Tariq Islam Crownhall · Crownhall · 2468.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crownhall Owner | admin@example.com | password | Every book, settings, and users |
| Amina Begum Crownhall | manager@bike-rental.test | password | Money, crew, and suppliers |
| Yusuf Islam Crownhall | staff@bike-rental.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Bike Rental**. The first sample already there is “Bike Rental record 1 · Amina Begum Crownhall · Crownhall”.
3. The lead checks **Money · Crownhall** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Bike Rental**.
5. The day closes with a line on **Diary · Crownhall**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crownhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crownhall uses it for the desk assistant: draft a reply, summarize **Diary · Crownhall**, or turn a local business note into a customer message in the language of Sri Lanka.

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

Crownhall uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `CROW-0879`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Bike Rental stay readable in the local script. A post, a knowledge article, or a record title from **Bike Rental** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crownhall in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

