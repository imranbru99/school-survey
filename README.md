# Driftroom

School Survey at Driftroom is how a Santiago campus opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Driftroom](docs/screenshots/dashboard.svg)

School Survey is the education desk Driftroom runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftroom
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0380`
- Three roles: owner, lead, and floor
- Sample rows that name Driftroom and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 480 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftroom uses School Survey to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0380`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftroom only.

## Books

### School Survey

Table `b0380_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Class note** (`class_note`, text)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- School Survey record 1 · Mateo Cunha Driftroom · Driftroom · 2460.00
- School Survey record 2 · Sofia Duarte Driftroom · Driftroom · 2484.00
- School Survey record 3 · Camila Cunha Driftroom · Driftroom · 2508.00
- School Survey record 4 · Andre Duarte Driftroom · Driftroom · 2532.00

### Accounts · School Survey

Table `b0380_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)

Sample rows already loaded:

- School Survey party 1 · Lucia Cunha Driftroom · Driftroom · 2471.00
- School Survey party 2 · Diego Duarte Driftroom · Driftroom · 2495.00
- School Survey party 3 · Valentina Cunha Driftroom · Driftroom · 2519.00
- School Survey party 4 · Noah Duarte Driftroom · Driftroom · 2543.00

### Money · Driftroom

Table `b0380_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- School Survey cash 1 · Isabella Cunha Driftroom · Driftroom · 2482.00
- School Survey cash 2 · Leo Duarte Driftroom · Driftroom · 2506.00
- School Survey cash 3 · Maya Cunha Driftroom · Driftroom · 2530.00
- School Survey cash 4 · Owen Duarte Driftroom · Driftroom · 2554.00

### Crew · Santiago

Table `b0380_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- School Survey crew 1 · Mateo Cunha Driftroom · Driftroom · 2493.00
- School Survey crew 2 · Sofia Duarte Driftroom · Driftroom · 2517.00
- School Survey crew 3 · Camila Cunha Driftroom · Driftroom · 2541.00
- School Survey crew 4 · Andre Duarte Driftroom · Driftroom · 2565.00

### Suppliers · School Survey

Table `b0380_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- School Survey supply 1 · Lucia Cunha Driftroom · Driftroom · 2504.00
- School Survey supply 2 · Diego Duarte Driftroom · Driftroom · 2528.00
- School Survey supply 3 · Valentina Cunha Driftroom · Driftroom · 2552.00
- School Survey supply 4 · Noah Duarte Driftroom · Driftroom · 2576.00

### Diary · Driftroom

Table `b0380_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- School Survey diary 1 · Isabella Cunha Driftroom · Driftroom · 2515.00
- School Survey diary 2 · Leo Duarte Driftroom · Driftroom · 2539.00
- School Survey diary 3 · Maya Cunha Driftroom · Driftroom · 2563.00
- School Survey diary 4 · Owen Duarte Driftroom · Driftroom · 2587.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftroom Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Driftroom | manager@school-survey.test | password | Money, crew, and suppliers |
| Sofia Duarte Driftroom | staff@school-survey.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **School Survey**. The first sample already there is “School Survey record 1 · Mateo Cunha Driftroom · Driftroom”.
3. The lead checks **Money · Driftroom** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · School Survey**.
5. The day closes with a line on **Diary · Driftroom**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftroom uses it for the desk assistant: draft a reply, summarize **Diary · Driftroom**, or turn a education note into a customer message in the language of Chile.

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

Driftroom uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `DRIF-0380`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for School Survey stay readable in the local script. A post, a knowledge article, or a record title from **School Survey** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftroom in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

