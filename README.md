# Gito Gatos — Recruitment & Creative Agency Web Application

**COS10026: Web Technology Project (Applied Web Project – Part 2)**  
*Semester 1, 2026 · Swinburne University of Technology (Can Tho Campus)*

*Instructed by Mr. Wilson Doan*

---

## 1. Project Overview

**Gito Gatos** (Meowdia Creative Digital Media Agency) is a dynamic, database-driven recruitment web application upgraded from a static HTML5/CSS3 prototype (Part 1) into a full-stack PHP and MySQL/MariaDB system (Part 2).

### Key Technical & Security Highlights
* **Modular PHP Architecture:** Shared UI elements (`nav.inc`, `footer.inc`) and database configuration (`settings.php`) are decoupled for maintainability.
* **3NF Normalised Database:** Relational MariaDB schema (`jobs`, `job_skills`, `eoi`, `eoi_skills`, `about`/`members`, `users`) enforcing referential integrity (`ON DELETE CASCADE`).
* **Server-Side Validation & Sanitisation:** Client-side validation is disabled (`novalidate`); all inputs are trimmed, stripped, validated, and escaped (`htmlspecialchars`) on the server with sticky form state via PHP sessions.
* **Security Best Practices (HD Standard):**
  * Parameterised **Prepared Statements** (`mysqli_prepare`) across database queries to prevent SQL Injection (SQLi).
  * Cryptographic password hashing (`password_hash` / `password_verify`) and session regeneration for HR authentication.
  * Direct URL access guards on processing and management endpoints (`process_eoi.php`, `manage.php`).
* **Zero Core JavaScript:** Built strictly with semantic HTML5, responsive CSS3, PHP, and MySQL.

---

## 2. Live Links & Project Resources

* **Static Prototype (GitHub Pages):** [https://bachcodetinh.github.io/gito_gatos/](https://bachcodetinh.github.io/gito_gatos/)
* **GitHub Repository:** [https://github.com/bachcodetinh/gito_gatos](https://github.com/bachcodetinh/gito_gatos)
* **Jira Project Board:** [https://btyenngan6608.atlassian.net/browse/COS26P1](https://btyenngan6608.atlassian.net/browse/COS26P1)

---

## 3. Page & Feature List

### Application & EOI Processing (`apply.php` & `process_eoi.php`)

- **Dynamic Application Form (`apply.php`):**
  - **Context-Aware Pre-fill & Skill Filtering:** Clicking a job CTA (`apply.php?job_ref=FED01`) automatically pre-fills the job reference number and renders only that position's required skills via an SQL `INNER JOIN` between `jobs` and `job_skills`. Direct visits display all available skill groups while enforcing job-skill matching on submission.
  - **WCAG Semantic Accessibility:** Wraps skill groups in `<fieldset>` and `<legend>` tags with dynamic job titles so screen readers announce full context for every checkbox.
  - **Zero Client-Side Validation & Pure-PHP Reset:** Uses `novalidate` to delegate 100% of validation to the server, and implements a JavaScript-free form reset via `apply.php?reset=1` to clear sticky session states.

- **Server-Side Guard, Validation & Persistence (`process_eoi.php`):**
  - **Direct Access Protection:** Blocks direct GET/URL requests to `process_eoi.php` and redirects users safely back to `apply.php`.
  - **Multi-Layer Validation & Sanitization:** Sanitizes all inputs (`trim`, `stripslashes`, and `htmlspecialchars` against XSS) and validates real calendar dates and applicant age (15–80) via `DateTime`, Australian state-to-postcode prefix matching, email format, and 8–12 digit phone numbers.
  - **Flash Session & Sticky Form UX:** Stores validation errors and sanitized inputs in `$_SESSION` flash variables so the form retains user entries upon redirect without exposing raw database errors (`MYSQLI_REPORT_OFF`).
  - **3NF Relational Schema & Auto-Setup:** Normalises data across 4 InnoDB tables (`jobs`, `job_skills`, `eoi`, `eoi_skills`) with a composite primary key `(EOInumber, skill_id)`, `ON DELETE CASCADE` referential integrity, and automatic `CREATE TABLE IF NOT EXISTS` initialization.
  - **SQL Injection Defense & Atomic EOI Generation:** Uses 100% parameterized Prepared Statements (`mysqli_prepare`, `bind_param`), validates submitted `skill_id`s against a database whitelist for the chosen job, and retrieves the auto-incremented `#EOInumber` (default status: `New`) via `$conn->insert_id`.


---

## 4. Folder Structure

```text
gito_gatos/
├── common_html/          # Reusable PHP include partials (nav.inc, footer.inc)
├── database/             # Clean SQL dump file for database setup
├── fonts/                # Local web typography files (.woff2, .ttf)
├── images/               # Optimised media assets (lowercase, hyphen-separated)
├── page-css/             # Page-specific stylesheets
├── styles.css            # Global external stylesheet
├── settings.php          # Local MySQL/MariaDB connection credentials
├── index.php             # Home page
├── jobs.php              # Dynamic job descriptions & search
├── apply.php             # Dynamic job application form
├── process_eoi.php       # Server-side EOI validation & persistence
├── login.php             # HR login page
├── logout.php            # Session termination script
├── manage.php            # HR EOI management dashboard
└── about.php             # Team profile & dynamic database contributions
```

---

## 5. Local Setup & Run Instructions

1. **Prerequisites:** Install **XAMPP** (or MAMP/WAMP) with PHP 8.x and MariaDB/MySQL.
2. **Clone / Extract Project:**
   * Place the project folder inside your local server's web root (e.g., `htdocs/gito_gatos/`).
   * Ensure the root folder is named `gito_gatos` so relative paths resolve properly.
3. **Database Setup:**
   * Start **Apache** and **MySQL** in the XAMPP Control Panel.
   * Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
   * Create a new database named `database_gito_gatos` (collation: `utf8mb4_general_ci`).
   * Go to the **Import** tab and import the `.sql` file located in the `database/` folder.
4. **Configuration (`settings.php`):**
   * Verify that `settings.php` matches your local environment:
     ```php
     $host = "localhost";
     $user = "root";
     $pwd  = "";
     $sql_db = "database_gito_gatos";
     ```
5. **Run the Application:**
   * Open your browser and navigate to `http://localhost/gito_gatos/index.php`.
6. **HR Manager Demo Credentials (Marker Access):**
   * **Login URL:** `http://localhost/gito_gatos/login.php`
   * **Username:** `admin`
   * **Password:** `admin`

---

## 6. Team Members & Acknowledgements


### Team Members
| Name | Student ID | Role | Primary Responsibilities |
| :--- | :--- | :--- | :--- |
| `Lê Bá Cao Minh`<br>`(Mon Le)` | `SWC00082`<br>`106913544` | Tech Lead <br> UI/UX <br> Developer| `apply.php`, `process_eoi.php`, 3NF Database Schema (`eoi`, `eoi_skills`, `job_skills`), Dynamic Skill Management (`manage.php`), UI/UX & Media Assets |
| `Bùi Thụy Yến Ngân (Bo Bui)` | `SWC00062`<br>`106913256` | Project Manager & UI/UX | `jobs.php`, `search.php`, `settings.php`, Database Schema (`jobs`, `job_requirements`, `job_responsibilities`), Job Editing (`manage.php`), UI/UX & Media Assets |
| `Nguyễn Hoàng Đăng Dương` | `SWC00050` | Developer | `index.php`, `about.php`, `login.php` (Authentication), Database Schema (`members`, `member_roles`, `member_sections`, `contributions`), EOI Management (`manage.php`) |

### Acknowledgements & Credits

We are a group of first year (first semester) students, majoring in Computer Science, studying at Swinburne University Can Tho.

This is our group project within CS10026 - one of CompSci foundational courses.
Our project is instructed by a handsome man called Wilson Doan, we like this guy's education approach and teaching style, his accent is charming. Please raise his salary so he can put more efforts on teaching us.

Shout out to Mr. Brian Truong and Ms. Jade for their detailed feedbacks which helped us made significant improvements for the UX.
Shout out to Mr. Phi Le, Ms. Vivian Nguyen and Ms. Shiny Nguyen for facility supports. The campus TVs saved our lives.
Shout out to Robusta Honey black iced coffee for keeping Mon Le awake every Refractorization day.

Shout out to SUT Canvas materials, MDN,, W3 schools, CSS tricks, The Odin Project, joshwcomeau, Codegenes, Stack Overflow, Browser Stack, Fontfyi, flexboxfroggy, gridgarden,  WPTuts, Figma, TD Sunshine, Chrome for Developers, freeCodeCamp, Pro Git, Gemini Plus.
