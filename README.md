# Juniperpost

For agriculture in Nairobi, Juniperpost uses Farm White Label instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Juniperpost](docs/screenshots/dashboard.svg)

Farm White Label is the agriculture desk Juniperpost runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperpost
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0536`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperpost and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 636 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperpost uses Farm White Label to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0536`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperpost only.

## Books

### Farm White Label

Table `b0536_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Field note** (`field_note`, text)
- **Reference** (`reference_code`, string)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Farm White Label record 1 · Amara Mwangi Juniperpost · Juniperpost · 624.00
- Farm White Label record 2 · Chika Okeke Juniperpost · Juniperpost · 648.00
- Farm White Label record 3 · Kwame Mwangi Juniperpost · Juniperpost · 672.00
- Farm White Label record 4 · Amina Okeke Juniperpost · Juniperpost · 696.00

### Accounts · Farm White Label

Table `b0536_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Owner** (`owner_name`, string)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Farm White Label party 1 · Jelani Mwangi Juniperpost · Juniperpost · 635.00
- Farm White Label party 2 · Zuri Okeke Juniperpost · Juniperpost · 659.00
- Farm White Label party 3 · Kofi Mwangi Juniperpost · Juniperpost · 683.00
- Farm White Label party 4 · Ayo Okeke Juniperpost · Juniperpost · 707.00

### Money · Juniperpost

Table `b0536_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Farm White Label cash 1 · Imani Mwangi Juniperpost · Juniperpost · 646.00
- Farm White Label cash 2 · Thabo Okeke Juniperpost · Juniperpost · 670.00
- Farm White Label cash 3 · Nia Mwangi Juniperpost · Juniperpost · 694.00
- Farm White Label cash 4 · Sefu Okeke Juniperpost · Juniperpost · 718.00

### Crew · Nairobi

Table `b0536_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Farm White Label crew 1 · Amara Mwangi Juniperpost · Juniperpost · 657.00
- Farm White Label crew 2 · Chika Okeke Juniperpost · Juniperpost · 681.00
- Farm White Label crew 3 · Kwame Mwangi Juniperpost · Juniperpost · 705.00
- Farm White Label crew 4 · Amina Okeke Juniperpost · Juniperpost · 729.00

### Suppliers · Farm White Label

Table `b0536_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Farm White Label supply 1 · Jelani Mwangi Juniperpost · Juniperpost · 668.00
- Farm White Label supply 2 · Zuri Okeke Juniperpost · Juniperpost · 692.00
- Farm White Label supply 3 · Kofi Mwangi Juniperpost · Juniperpost · 716.00
- Farm White Label supply 4 · Ayo Okeke Juniperpost · Juniperpost · 740.00

### Diary · Juniperpost

Table `b0536_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Farm White Label diary 1 · Imani Mwangi Juniperpost · Juniperpost · 679.00
- Farm White Label diary 2 · Thabo Okeke Juniperpost · Juniperpost · 703.00
- Farm White Label diary 3 · Nia Mwangi Juniperpost · Juniperpost · 727.00
- Farm White Label diary 4 · Sefu Okeke Juniperpost · Juniperpost · 751.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperpost Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Juniperpost | manager@farm-white-label.test | password | Money, crew, and suppliers |
| Chika Okeke Juniperpost | staff@farm-white-label.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm White Label**. The first sample already there is “Farm White Label record 1 · Amara Mwangi Juniperpost · Juniperpost”.
3. The lead checks **Money · Juniperpost** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Farm White Label**.
5. The day closes with a line on **Diary · Juniperpost**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperpost uses it for the desk assistant: draft a reply, summarize **Diary · Juniperpost**, or turn a agriculture note into a customer message in the language of Kenya.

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

Juniperpost uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `JUNI-0536`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm White Label stay readable in the local script. A post, a knowledge article, or a record title from **Farm White Label** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperpost in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

