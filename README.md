# Brand Impersonation Detection System

A web application that analyzes email files to detect brand impersonation attempts — both text-based (fake brand names) and visual (fake logos).

---

## What It Does

You upload an email file through the web interface. The system then:

1. Sends the email to an AI-powered API that reads the text and extracts any brand names mentioned
2. Checks if those brand names look like they're impersonating real brands (e.g. "Amaz0n" trying to look like "Amazon")
3. Scans any images/logos in the email and compares them to known brand logos
4. Returns a result: **Safe**, **Textual Impersonation**, or **Visual Impersonation**

---

## Requirements

Make sure you have these installed before starting:

- **PHP** 8.0 or higher — [Download PHP](https://www.php.net/downloads)
- **Composer** — PHP's package manager — [Download Composer](https://getcomposer.org/)
- **MySQL** — for the database — [Download MySQL](https://dev.mysql.com/downloads/)
- **Node.js & npm** — for frontend assets — [Download Node.js](https://nodejs.org/)

> **Not sure if you have these?** Open your terminal and run `php -v`, `composer -v`, `mysql --version`, and `node -v`. If they all show version numbers, you're good.

---

## Setup Steps

### 1. Install PHP dependencies

```bash
composer install
```

### 2. Install frontend dependencies

```bash
npm install
```

### 3. Create your environment file

Copy the example config file and rename it:

```bash
cp .env.example .env
```

Then generate a secret key for the app:

```bash
php artisan key:generate
```

### 4. Set up the database

Open the `.env` file in any text editor and update these lines with your MySQL details:

```
DB_DATABASE=your_database_name
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
```

Then create the database tables:

```bash
php artisan migrate
```

### 5. Build frontend assets

```bash
npm run dev
```

> Keep this running in a separate terminal while you use the app.

### 6. Start the app

```bash
php artisan serve
```

Open your browser and go to: **http://localhost:8000**

---

## How to Use

1. Go to `http://localhost:8000` in your browser
2. Upload an email file using the form
3. The system will analyze it and show you the result

---

## Project Structure (Quick Overview)

```
app/Http/Controllers/mainController.php   — main logic (handles file upload & detection)
resources/views/                          — HTML pages
routes/web.php                            — URL routes
public/logo/                              — brand logo images used for visual comparison
```

---

## Notes

- The text analysis relies on an external Python/AI API. If that service is down, text detection won't work.
- The visual detection compares logos from the `public/logo/` folder — make sure those files are present.
