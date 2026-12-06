# Congregation Management Platform (ProgramsJW)

> **Disclaimer:** This is an independent, community-built open-source tool created to assist with local congregation scheduling and organization. It is **not** officially affiliated with, endorsed by, or directly connected to the Watch Tower Bible and Tract Society or the official Jehovah's Witnesses organization. All sample and seeded data in this repository uses strictly fictional names and records.

---

## Overview

A full-stack web application built with **Laravel** and **Livewire** designed to streamline congregation logistics, midweek and weekend meeting schedules, field service programs, and role-based member assignments.

### Key Features
* **Public Homepage:** Clean landing view introducing the platform and public schedule access.
* **Meetings Scheduling:** Structured management for midweek programs, capable of exporting to print.
* **Brothers Management:** Brothers can have accounts with selected modules.
* **Interactive UI:** Reactive components powered by Livewire and Bootstrap for real-time updates without full page reloads.
* **Custom Artisan Tooling:** Built-in CLI commands for remote thumbnail generation and automated localization updates.

---

## Tech Stack & Requirements

* **Backend:** PHP 8.2+, Laravel, Livewire
* **Frontend:** Blade, Bootstrap 5, Vite / NPM
* **Database:** MySQL / MariaDB
* **Local Environment:** XAMPP, Laragon, or any standard LAMP/LEMP stack with Composer and Node.js installed

---

## Local Installation (after clonning the repository in your PC)

### Step 1
```bash
composer install
npm install
npm audit fix
cp .env.example .env
php artisan key:generate
npm run build
```

### Step 2
```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=programsjw
DB_USERNAME=root
DB_PASSWORD=
```

### Step 3
```bash
php artisan storage:link
php artisan migrate
php artisan db:seed
```

### Step 4
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize
php artisan clear-compiled
php artisan serve
```

### Extras
```bash
php artisan thumbnails:generate --remote
php artisan lang:update
```

## Contributing & Usage

If you would like to reuse components from this project or collaborate, please reach out first. Contributions focused on maintaining the platform, fixing bugs, and building new features within this repository are preferred over creating separate forks.

## Active Roadmap

* [x] Public homepage and foundational layout
* [X] Automated conflict detection for overlapping member assignments in the midweek meetings
* [X] Printable PDF/export views for midweek meetings
* [ ] Territory control sheets
* [ ] Expanded role-based permissions and congregation audit logs
* [ ] Feature request form
* [ ] Spanish, Portuguese and French Translations