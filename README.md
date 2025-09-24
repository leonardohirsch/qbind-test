# Italian VAT – App

A small **PHP 8.1+** application to **validate and auto-correct** Italian VAT numbers from a **CSV upload** and a **single-entry form**.  
Results are stored in MySQL and shown in three groups: **Valid**, **Corrected**, **Invalid**.

---

## Table of Contents

- [Features](#features)
- [Project Structure](#project-structure)
- [Data Model](#data-model)
- [Installation (XAMPP)](#installation-xampp)
- [Configuration](#configuration)
- [Routes](#routes)
- [Usage](#usage)
- [Development](#development)
- [Troubleshooting](#troubleshooting)

---

## Features

- **CSV import** (`id, vat_number`) – only the `vat_number` column is processed.
- **Single-VAT test form** with status & feedback.
- **Auto-corrections**: trim, uppercase, remove spaces/hyphens, add `IT` when 11 digits present.
- **Persistence** of valid, corrected, and invalid results.
- **Lists by status**: Valid / Corrected / Invalid.

---

## Project Structure

```
project/
├─ composer.json
├─ config/
│  └─ config.php
├─ database/
│  ├─ migrations.sql
│  └─ seed.sql
├─ public/
│  ├─ .htaccess
│  └─ index.php
├─ src/
│  └─ Vat/
│     ├─ Contracts/
│     │  └─ Shared/
│     ├─ Enums/
│     │  ├─ Shared/
│     │  └─ It/
│     ├─ Http/
│     │  ├─ VatUploadController.php
│     │  ├─ VatResultsController.php
│     │  └─ VatTestController.php
│     └─ Services/
│        ├─ Shared/
│        │  ├─ BaseCorrector.php
│        │  ├─ PdoVatRepository.php
│        │  ├─ VatCsvImporter.php
│        │  ├─ VatService.php
│        │  ├─ ValidationResult.php
│        │  └─ MemoryCodeCatalog.php
│        └─ It/
│           └─ ItalianVatValidator.php
└─ views/
   ├─ home.php
   ├─ results.php
   ├─ test.php
   ├─ upload_form.php
   ├─ upload_error.php
   └─ upload_result.php
```

**Autoload**: PSR-4 maps `Vat\` → `src/Vat/` (see `composer.json`).

---

## Data Model

Main table: `vat_numbers`

| Column      | Type             | Notes                                                             |
| ----------- | ---------------- | ----------------------------------------------------------------- |
| id          | BIGINT AI PK     |                                                                   |
| input_value | VARCHAR(64)      | user/CSV input                                                    |
| final_value | VARCHAR(64) NULL | e.g. `IT123...` when `corrected`                                  |
| status      | ENUM             | `valid` \| `corrected` \| `invalid`                               |
| source      | ENUM             | `csv` \| `manual`                                                 |
| corrections | JSON             | JSON array of **codes** (e.g. `["uppercased","added_prefix_it"]`) |
| error_code  | VARCHAR(64) NULL | Validation error **code** (e.g. `must_have_11_digits`)            |
| created_at  | DATETIME         | default `CURRENT_TIMESTAMP`                                       |

---

## Installation (XAMPP)

1. **Place the project** under your XAMPP docroot, e.g. `C:\xampp\htdocs\`.

2. **Install Composer deps**

   ```bash
   composer install
   composer dump-autoload -o
   ```

3. **Database**

   - Create DB/table:
     ```bash
     mysql -u root -p < database/migrations.sql
     ```
   - (Optional) Seed sample data:
     ```bash
     mysql -u root -p < database/seed.sql
     ```

4. **Configure** `config/config.php` (DSN, upload rules).

5. **Apache Rewrites**  
   The app provides `public/.htaccess`

6. **Open the app**

---

## Configuration

`config/config.php` example:

```php
<?php
return [
  'db' => [
    'dsn'  => 'mysql:host=localhost;dbname=vat;charset=utf8mb4',
    'user' => 'root',
    'pass' => '',
    'options' => [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
  ],
  'upload' => [
    'dir'           => __DIR__ . '/../public/uploads',
    'allowed_extensions'  => ['csv'],
    'allowed_mimes' => ['text/plain','text/csv','application/csv','application/vnd.ms-excel'],
  ]
];
```

---

## Routes

- `GET  /` → Home (links)
- `GET  /upload` → CSV upload form
- `POST /upload` → Process CSV
- `GET  /results` → Three columns: Valid / Corrected / Invalid
- `GET|POST /test` → Single VAT form

---

## Usage

### CSV

- Expected header: only `vat_number` is used.
- Delimiter: **comma**.
- Upload at `/upload`.

### Single VAT form

- `/test` → enter a VAT and get:
  - **status** (`valid` \| `corrected` \| `invalid`)
  - if **invalid** → _why_
  - if **corrected** → _what was corrected_ + **final** value

### Results

- `/results` renders three tables:
  - **Valid VAT numbers**
  - **Corrected VAT numbers**
  - **Incorrect VAT numbers**

---

## Development

### Requirements

- PHP **8.1+**
- MySQL 8
- Composer

### Composer autoload

PSR-4: `"Vat\\": "src/Vat/"`

### Helpful scripts

```json
"scripts": {
  "dump": "composer dump-autoload -o",
  "lint": "vendor/bin/phpcs --standard=PSR12 --extensions=php src/ public/",
  "lint:fix": "vendor/bin/phpcbf --standard=PSR12 --extensions=php src/ public/"
}
```

Install dev tools:

```bash
composer require --dev squizlabs/php_codesniffer:^3.9
```

### Design notes

- **Contracts** (interfaces): `Corrector`, `Validator`, `VatRepository`, `CodeCatalog`, etc.
- **Enums**: `VatStatus`, corrections, validation errors.  
  DB stores **codes**, not messages.
- **Main Services**:
  - `BaseCorrector` (format normalization)
  - `ItalianVatValidator` (specific rules)
  - `VatService` (orchestration)
  - `VatCsvImporter`
- **Presentation**:
  - PHP views in `/views`.
  - `MemoryCodeCatalog` maps `codes` so views can display messages.

---

## i18n

- Messages are wrapped in `_()`.

---

## Troubleshooting

**404 on links like `/upload`**

- Ensure `public/.htaccess` exists.

**JSON column not supported**

- Switch `corrections` to `TEXT`.

---
