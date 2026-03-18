# Web Feedback Survey System (V2)

A PHP & MySQL based responsive web survey interface and administrative dashboard for collecting visitor feedback. 
Designed with premium glassmorphism UI and dynamic analytics using Chart.js.

## 🌟 Features (Version 2)
- **Responsive Survey UI:** Modern UI tailored for gathering structured feedback.
- **Dynamic Admin Dashboard:** Real-time metrics powered by Chart.js (Doughnut, Bar, and Line charts).
- **Secure Handling:** JSON encoded dynamic fields for multiple selections, PDO error handled.
- **Git & GitHub Ready:** Safe versioning with `.gitignore` properly securing credentials.

---

## 🛠 Prerequisites
- PHP 7.4 or higher
- MySQL / MariaDB 10.4+
- Web server (Apache/Nginx)

## 🚀 Setup Instructions

### 1. Database Configuration
A sample initialization file is provided in `db_setup.sql`.
1. Open your MySQL terminal or IDE.
2. Run the queries from `db_setup.sql` to generate the `POLL` database and `feedback` table schema.
3. (Optional) Run `insert_samples.sql` to populate 50 realistic mock records for development / testing.

### 2. Connect the Application to DB
1. Copy the example configuration:
   ```bash
   cp poll/db.example.php poll/db.php
   ```
2. Update `poll/db.php` with your local MySQL credentials (`$user`, `$pass`). 
   *(Note: `poll/db.php` is intentionally excluded via `.gitignore` to prevent credential leaks).*

### 3. Running Locally
Simply serve the application from your web root (e.g., `/opt/bitnami/apache/htdocs/` or using `php -S`):
```bash
cd poll
php -S localhost:8000
```
- **Survey App:** http://localhost:8000/index.php
- **Admin App:** http://localhost:8000/admin.php

---

## 🔒 Security Checklist (Deployment to GitHub)
This repository is pre-configured to be safely deployed to open source environments:
- [x] **Database Credentials Withheld:** `poll/db.php` is explicitly ignored. `db.example.php` is provided.
- [x] **AWS / Server Secrets Withheld:** `.gitignore` actively ignores `.pem` keys and local infrastructure `AWS.txt` records.
- [x] **PDO Prepared Statements:** Used in `submit.php` to defend against SQL Injection.
- [x] **XSS Prevention:** `htmlspecialchars` is vigorously used across `admin.php` variables.

## 📝 Directory Structure
```
.
├── poll/
│   ├── index.php         # Public survey form
│   ├── submit.php        # Form processing logic
│   ├── admin.php         # Secure dashboard with dynamic charts
│   ├── style.css         # Master CSS Theme
│   └── db.example.php    # DB configuration template
├── README.md             # Developer documentation
├── db_setup.sql          # DB initialization 
└── insert_samples.sql    # Testing mock data
```
