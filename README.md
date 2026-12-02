# Swiftworks

Swiftworks keeps Approval Workflow Retail on one screen so a retail team in Casablanca can see jobs, stock, and cash together.

![Dashboard of Swiftworks](docs/screenshots/dashboard.svg)

Approval Workflow Retail is the retail desk Swiftworks runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swiftworks
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0075`
- Three roles: owner, lead, and floor
- Sample rows that name Swiftworks and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 175 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swiftworks uses Approval Workflow Retail to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0075`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swiftworks only.

## Books

### Approval Workflow Retail

Table `b0075_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Approval Workflow Retail record 1 · Amara Osei · Swiftworks · 1465.00
- Approval Workflow Retail record 2 · Chika Boateng · Swiftworks · 1489.00
- Approval Workflow Retail record 3 · Kwame Osei · Swiftworks · 1513.00
- Approval Workflow Retail record 4 · Amina Boateng · Swiftworks · 1537.00

### Accounts · Approval Workflow Retail

Table `b0075_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Approval Workflow Retail party 1 · Jelani Osei · Swiftworks · 1476.00
- Approval Workflow Retail party 2 · Zuri Boateng · Swiftworks · 1500.00
- Approval Workflow Retail party 3 · Kofi Osei · Swiftworks · 1524.00
- Approval Workflow Retail party 4 · Ayo Boateng · Swiftworks · 1548.00

### Money · Swiftworks

Table `b0075_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Approval Workflow Retail cash 1 · Imani Osei · Swiftworks · 1487.00
- Approval Workflow Retail cash 2 · Thabo Boateng · Swiftworks · 1511.00
- Approval Workflow Retail cash 3 · Nia Osei · Swiftworks · 1535.00
- Approval Workflow Retail cash 4 · Sefu Boateng · Swiftworks · 1559.00

### Crew · Casablanca

Table `b0075_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Approval Workflow Retail crew 1 · Amara Osei Swiftworks · Swiftworks · 1498.00
- Approval Workflow Retail crew 2 · Chika Boateng Swiftworks · Swiftworks · 1522.00
- Approval Workflow Retail crew 3 · Kwame Osei Swiftworks · Swiftworks · 1546.00
- Approval Workflow Retail crew 4 · Amina Boateng Swiftworks · Swiftworks · 1570.00

### Suppliers · Approval Workflow Retail

Table `b0075_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Approval Workflow Retail supply 1 · Jelani Osei Swiftworks · Swiftworks · 1509.00
- Approval Workflow Retail supply 2 · Zuri Boateng Swiftworks · Swiftworks · 1533.00
- Approval Workflow Retail supply 3 · Kofi Osei Swiftworks · Swiftworks · 1557.00
- Approval Workflow Retail supply 4 · Ayo Boateng Swiftworks · Swiftworks · 1581.00

### Diary · Swiftworks

Table `b0075_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Approval Workflow Retail diary 1 · Imani Osei Swiftworks · Swiftworks · 1520.00
- Approval Workflow Retail diary 2 · Thabo Boateng Swiftworks · Swiftworks · 1544.00
- Approval Workflow Retail diary 3 · Nia Osei Swiftworks · Swiftworks · 1568.00
- Approval Workflow Retail diary 4 · Sefu Boateng Swiftworks · Swiftworks · 1592.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swiftworks Owner | admin@example.com | password | Every book, settings, and users |
| Amara Osei Swiftworks | manager@approval-workflow-retail.test | password | Money, crew, and suppliers |
| Chika Boateng Swiftworks | staff@approval-workflow-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Approval Workflow Retail**. The first sample already there is “Approval Workflow Retail record 1 · Amara Osei · Swiftworks”.
3. The lead checks **Money · Swiftworks** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Approval Workflow Retail**.
5. The day closes with a line on **Diary · Swiftworks**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swiftworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swiftworks uses it for the desk assistant: draft a reply, summarize **Diary · Swiftworks**, or turn a retail note into a customer message in the language of Morocco.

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

Swiftworks uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `SWIF-0075`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Approval Workflow Retail stay readable in the local script. A post, a knowledge article, or a record title from **Approval Workflow Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swiftworks in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

