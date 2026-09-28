# Shuddho Bazar - Bangladeshi Pure Food E-Commerce Platform
## Phase 1: Foundation + Database + Hostinger Architecture

A professional, high-performance, lightweight PHP & MySQL e-commerce architecture engineered specifically for **Hostinger Shared Hosting** (cPanel / hPanel).

---

### Project Architecture Overview

```text
/
├── .htaccess                   # Hostinger Apache rewrites, gzip compression & security headers
├── index.php                   # Public Front Controller & Router dispatcher
├── database.sql                # Complete MySQL schema (13 relational tables + seeds)
├── README.md                   # Deployment and configuration manual
│
├── config/
│   ├── config.example.php      # Configuration template with full settings
│   ├── config.php              # Active configuration & environment reader
│   └── database.php            # Singleton PDO database connection factory
│
├── app/
│   ├── bootstrap.php           # Autoloader, secure session, CSRF and error handler
│   ├── Controllers/            # Controller layer (Phase 2 & 3)
│   ├── Models/                 # Data model layer
│   ├── Services/
│   │   ├── Router.php          # Fast lightweight URL router with regex matching
│   │   └── ErrorHandler.php    # Error & exception logger (storage/logs/app.log)
│   ├── Helpers/
│   │   └── functions.php       # CSRF, XSS escaping, BDT currency formatter, sanitization
│   └── Middleware/
│       └── CsrfMiddleware.php  # CSRF validation on all POST/PUT/DELETE requests
│
├── admin/                      # Admin views and resources (Phase 2)
│   └── views/
│
├── api/                        # Lightweight JSON endpoints
│
├── assets/                     # Static CSS, JS, and image assets
│   ├── css/
│   ├── js/
│   └── images/
│
├── uploads/                    # Dynamic product/brand images
│   ├── .htaccess               # Disables PHP script execution in uploads
│   ├── products/
│   ├── categories/
│   └── brands/
│
└── storage/                    # Application storage
    ├── .htaccess               # Blocks all public HTTP access to storage
    ├── logs/                   # app.log
    └── cache/
```

---

### Database Schema (13 Relational Tables)

All tables use `InnoDB` engine with `utf8mb4_unicode_ci` collation for full Bangla Unicode support.

1. **`admins`**: Administrative accounts with bcrypt password hashes and roles (`super_admin`, `admin`, `manager`).
2. **`users`**: Registered or quick-order customers with phone numbers, delivery addresses, and geographic divisions.
3. **`categories`**: Food categories (Mustard Oil, Natural Honey, Pure Ghee, Coconut Oil, Olive Oil, Premium Dates, Organic Spices, Dry Food).
4. **`brands`**: Producer brands with logos and descriptions (Shuddho Farm Fresh, Sundarban Natural, Pabna Dairy).
5. **`products`**: Catalog items with SKU, regular price, discount price, stock count, stock status, weight, unit, tags, and SEO fields.
6. **`product_variants`**: Packaging variations (e.g. 500ml, 1 Liter, 2 Liter, 5 Liter, 250g, 1kg) with individual SKUs and prices.
7. **`product_images`**: Multi-image gallery and thumbnail management with sorting.
8. **`orders`**: Orders with order numbers, customer details, shipping address, bKash TrxID, delivery charges, and statuses.
9. **`order_items`**: Order line items recording price snapshots at the time of purchase.
10. **`reviews`**: Verified customer reviews with 1-5 star ratings and admin moderation gate.
11. **`coupons`**: Discount coupons with percentage/fixed rates, expiry dates, and usage limits.
12. **`settings`**: Dynamic key-value store for bKash numbers, WhatsApp contact, delivery rates, and store info.
13. **`seo_settings`**: Page-level SEO metadata, Open Graph cards, and Schema.org structured data.

---

### Step-by-Step Hostinger Shared Hosting Deployment

#### 1. Upload Project Files
* Open **Hostinger hPanel** or **cPanel**.
* Go to **File Manager** -> Open `public_html`.
* Upload all project files to `public_html/` (or your chosen subfolder/subdomain).
* Ensure hidden files like `.htaccess` are visible and uploaded.

#### 2. Create MySQL Database
* In Hostinger hPanel, navigate to **Databases** -> **MySQL Databases**.
* Create a new database: e.g. `u123456789_shuddho`.
* Create a database user with a strong password.
* Assign all privileges to the user for that database.

#### 3. Import `database.sql`
* Click **Enter phpMyAdmin** next to your newly created database in Hostinger.
* Click on the database name in the left sidebar.
* Go to the **Import** tab.
* Choose `database.sql` from your computer or server and click **Go**.
* Confirm that all 13 tables and initial seed data are imported.

#### 4. Configure `config/config.php`
* In File Manager, open `config/config.php`.
* Set your Hostinger database details:
  ```php
  'db' => [
      'host' => 'localhost',
      'port' => 3306,
      'database' => 'u123456789_shuddho',
      'username' => 'u123456789_user',
      'password' => 'YourHostingerPasswordHere',
      'charset' => 'utf8mb4',
  ]
  ```
* Set `'app_env' => 'production'` and `'app_debug' => false`.
* Set `'app_url'` to your actual domain (e.g. `https://yourdomain.com`).

#### 5. Verify Permissions
* Ensure `uploads/` directory has write permission (`0755`).
* Ensure `storage/` and `storage/logs/` have write permission (`0755`).

---

### Security Architecture

* **SQL Injection Immunity:** Strict PDO prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`.
* **Cross-Site Request Forgery (CSRF):** Automatic token issuance and validation via `CsrfMiddleware` and `csrf_field()`.
* **Cross-Site Scripting (XSS):** Automated UTF-8 entity escaping via the `e()` helper function.
* **Session Hardening:** Cookie configured with `HttpOnly`, `SameSite=Lax`, and `Secure` over HTTPS.
* **Upload Shield:** `.htaccess` placed inside `uploads/` completely blocks execution of `.php`, `.phtml`, or script extensions.
* **Storage Protection:** Direct HTTP access to `storage/` and `storage/logs/app.log` is denied at the Apache level.

---

### Phase 1 Verification Checklist

- [x] Lightweight PHP MVC / Front Controller architecture created.
- [x] Application Bootstrap (`app/bootstrap.php`) with autoloader and session hardening.
- [x] Configuration system (`config/config.example.php` and `config/config.php`).
- [x] PDO Database Singleton (`config/database.php`).
- [x] Complete MySQL Schema with 13 relational tables & seed data (`database.sql`).
- [x] Security & utility helper functions (`app/Helpers/functions.php`).
- [x] Clean URL Router with dynamic pattern matching (`app/Services/Router.php`).
- [x] CSRF Protection Middleware (`app/Middleware/CsrfMiddleware.php`).
- [x] Production-safe Error & Exception Handler (`app/Services/ErrorHandler.php`).
- [x] Root `.htaccess` with URL rewriting, Gzip, browser caching, and headers.
- [x] Uploads `.htaccess` blocking script execution.
- [x] Storage `.htaccess` blocking public access.
- [x] Hostinger deployment manual (`README.md`).
- [x] PHP syntax linting: 100% passed with zero errors on PHP 8.2+.
- [x] Zero Node.js runtime dependency required for production.
