# Cedartable

Cedartable keeps Rent Collection on one screen so a real estate team in Osaka can see jobs, stock, and cash together.

![Dashboard of Cedartable](docs/screenshots/dashboard.svg)

Rent Collection is the real estate desk Cedartable runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedartable
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0403`
- Three roles: owner, lead, and floor
- Sample rows that name Cedartable and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 503 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedartable uses Rent Collection to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0403`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedartable only.

## Books

### Rent Collection

Table `b0403_record`.

- **Property** (`property_code`, string)
- **Address** (`address_line`, string)
- **Agent** (`agent_name`, string)
- **Opened** (`opened_on`, date)
- **Due** (`due_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Rent Collection record 1 · Hana Park Cedartable · Cedartable · 2897.00
- Rent Collection record 2 · Kenji Kim Cedartable · Cedartable · 2921.00
- Rent Collection record 3 · Mei Park Cedartable · Cedartable · 2945.00
- Rent Collection record 4 · Sora Kim Cedartable · Cedartable · 2969.00

### Accounts · Rent Collection

Table `b0403_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Rent Collection party 1 · Minh Park Cedartable · Cedartable · 2908.00
- Rent Collection party 2 · Aya Kim Cedartable · Cedartable · 2932.00
- Rent Collection party 3 · Wei Park Cedartable · Cedartable · 2956.00
- Rent Collection party 4 · Haruto Kim Cedartable · Cedartable · 2980.00

### Money · Cedartable

Table `b0403_cash`.

- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Rent Collection cash 1 · Linh Park Cedartable · Cedartable · 2919.00
- Rent Collection cash 2 · Jiwoo Kim Cedartable · Cedartable · 2943.00
- Rent Collection cash 3 · An Park Cedartable · Cedartable · 2967.00
- Rent Collection cash 4 · Riku Kim Cedartable · Cedartable · 2991.00

### Crew · Osaka

Table `b0403_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Rent Collection crew 1 · Hana Park Cedartable · Cedartable · 2930.00
- Rent Collection crew 2 · Kenji Kim Cedartable · Cedartable · 2954.00
- Rent Collection crew 3 · Mei Park Cedartable · Cedartable · 2978.00
- Rent Collection crew 4 · Sora Kim Cedartable · Cedartable · 3002.00

### Suppliers · Rent Collection

Table `b0403_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Rent Collection supply 1 · Minh Park Cedartable · Cedartable · 2941.00
- Rent Collection supply 2 · Aya Kim Cedartable · Cedartable · 2965.00
- Rent Collection supply 3 · Wei Park Cedartable · Cedartable · 2989.00
- Rent Collection supply 4 · Haruto Kim Cedartable · Cedartable · 3013.00

### Diary · Cedartable

Table `b0403_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Rent Collection diary 1 · Linh Park Cedartable · Cedartable · 2952.00
- Rent Collection diary 2 · Jiwoo Kim Cedartable · Cedartable · 2976.00
- Rent Collection diary 3 · An Park Cedartable · Cedartable · 3000.00
- Rent Collection diary 4 · Riku Kim Cedartable · Cedartable · 3024.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedartable Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Cedartable | manager@rent-collection.test | password | Money, crew, and suppliers |
| Kenji Kim Cedartable | staff@rent-collection.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Rent Collection**. The first sample already there is “Rent Collection record 1 · Hana Park Cedartable · Cedartable”.
3. The lead checks **Money · Cedartable** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Rent Collection**.
5. The day closes with a line on **Diary · Cedartable**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedartable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedartable uses it for the desk assistant: draft a reply, summarize **Diary · Cedartable**, or turn a real estate note into a customer message in the language of Japan.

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

Cedartable uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `CEDA-0403`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Rent Collection stay readable in the local script. A post, a knowledge article, or a record title from **Rent Collection** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedartable in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

