# Quietroom

Open Quietroom when the campus in Hanoi needs Supplier Manager Education handled beside payroll, vendors, and the week's cash.

![Dashboard of Quietroom](docs/screenshots/dashboard.svg)

Supplier Manager Education is the education desk Quietroom runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietroom
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0365`
- Three roles: owner, lead, and floor
- Sample rows that name Quietroom and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 465 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietroom uses Supplier Manager Education to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0365`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietroom only.

## Books

### Supplier Manager Education

Table `b0365_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Present** (`present_flag`, bool)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Supplier Manager Education record 1 · Hana Tan Quietroom · Quietroom · 2175.00
- Supplier Manager Education record 2 · Kenji Pham Quietroom · Quietroom · 2199.00
- Supplier Manager Education record 3 · Mei Tan Quietroom · Quietroom · 2223.00
- Supplier Manager Education record 4 · Sora Pham Quietroom · Quietroom · 2247.00

### Accounts · Supplier Manager Education

Table `b0365_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Window start** (`window_start`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Supplier Manager Education party 1 · Minh Tan Quietroom · Quietroom · 2186.00
- Supplier Manager Education party 2 · Aya Pham Quietroom · Quietroom · 2210.00
- Supplier Manager Education party 3 · Wei Tan Quietroom · Quietroom · 2234.00
- Supplier Manager Education party 4 · Haruto Pham Quietroom · Quietroom · 2258.00

### Money · Quietroom

Table `b0365_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Supplier Manager Education cash 1 · Linh Tan Quietroom · Quietroom · 2197.00
- Supplier Manager Education cash 2 · Jiwoo Pham Quietroom · Quietroom · 2221.00
- Supplier Manager Education cash 3 · An Tan Quietroom · Quietroom · 2245.00
- Supplier Manager Education cash 4 · Riku Pham Quietroom · Quietroom · 2269.00

### Crew · Hanoi

Table `b0365_crew`.

- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Supplier Manager Education crew 1 · Hana Tan Quietroom · Quietroom · 2208.00
- Supplier Manager Education crew 2 · Kenji Pham Quietroom · Quietroom · 2232.00
- Supplier Manager Education crew 3 · Mei Tan Quietroom · Quietroom · 2256.00
- Supplier Manager Education crew 4 · Sora Pham Quietroom · Quietroom · 2280.00

### Suppliers · Supplier Manager Education

Table `b0365_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Supplier Manager Education supply 1 · Minh Tan Quietroom · Quietroom · 2219.00
- Supplier Manager Education supply 2 · Aya Pham Quietroom · Quietroom · 2243.00
- Supplier Manager Education supply 3 · Wei Tan Quietroom · Quietroom · 2267.00
- Supplier Manager Education supply 4 · Haruto Pham Quietroom · Quietroom · 2291.00

### Diary · Quietroom

Table `b0365_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Supplier Manager Education diary 1 · Linh Tan Quietroom · Quietroom · 2230.00
- Supplier Manager Education diary 2 · Jiwoo Pham Quietroom · Quietroom · 2254.00
- Supplier Manager Education diary 3 · An Tan Quietroom · Quietroom · 2278.00
- Supplier Manager Education diary 4 · Riku Pham Quietroom · Quietroom · 2302.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietroom Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Quietroom | manager@supplier-manager-education.test | password | Money, crew, and suppliers |
| Kenji Pham Quietroom | staff@supplier-manager-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Supplier Manager Education**. The first sample already there is “Supplier Manager Education record 1 · Hana Tan Quietroom · Quietroom”.
3. The lead checks **Money · Quietroom** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Supplier Manager Education**.
5. The day closes with a line on **Diary · Quietroom**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietroom uses it for the desk assistant: draft a reply, summarize **Diary · Quietroom**, or turn a education note into a customer message in the language of Vietnam.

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

Quietroom uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `QUIE-0365`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Supplier Manager Education stay readable in the local script. A post, a knowledge article, or a record title from **Supplier Manager Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietroom in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in VND
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Vietnam and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

