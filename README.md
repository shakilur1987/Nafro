# NafroBD — Production E-commerce Platform

A high-performance, secure, production-grade PHP 8.2+ & MySQL/MariaDB e-commerce application engineered specifically for **Hostinger Shared Hosting** (cPanel / hPanel) and standard Apache environments.

---

### Key Features & Architecture

* **Pure Native PHP 8.2+ Architecture:** Runs directly on Apache + mod_php / FastCGI without Node.js, npm, Docker, or Redis runtime dependencies in production.
* **Bangla Unicode Support:** `utf8mb4_unicode_ci` throughout the entire database schema for seamless Bengali content handling.
* **Cryptographic Order Security:** Public order receipts use non-sequential, 256-bit cryptographically secure random tokens (`/order-success/{secure-token}`). Internal auto-increment IDs are never publicly exposed or enumerable.
* **Database Concurrency & Race Condition Shield:** Checkouts execute within atomic database transactions with row-level locking (`SELECT ... FOR UPDATE`) preventing negative stock and overselling.
* **Dynamic Delivery Rate Engine:** Delivery fees are dynamically retrieved from database settings (`delivery_charge_inside_dhaka` / `delivery_charge_outside_dhaka`) and verified strictly on the server. Client-submitted prices or totals are never trusted.
* **Unified Order Pipeline:** Quick One-Click Orders and multi-item Cart Checkouts share the same centralized server-side order validation, stock checking, and CSRF protection.
* **Phase 4 SEO System:** Automated JSON-LD structured data (Product, Organization, WebSite, BreadcrumbList), Open Graph, Twitter Cards, dynamic `sitemap.xml`, and `robots.txt`. Sensitive pages (`/cart`, `/checkout`, `/order-success/*`) are protected with `noindex, nofollow` and excluded from sitemaps.
* **Layered Security Architecture:**
  - Strict PDO prepared statements with disabled parameter emulation (`PDO::ATTR_EMULATE_PREPARES => false`).
  - Strict CSRF token validation on all state-changing `POST` operations.
  - HTML entity escaping via `e()` helper against XSS.
  - Hardened session cookies (`HttpOnly`, `SameSite=Lax`, `Secure`).
  - Apache `.htaccess` rules blocking script execution in `/uploads/` and blocking all access to `/storage/`.

---

### Project Structure

```text
/
├── .htaccess                   # Hostinger Apache rewrites, gzip compression & security headers
├── index.php                   # Public Front Controller & Router dispatcher
├── database.sql                # Complete MySQL schema (13 relational tables + initial seeds)
├── README.md                   # Production deployment manual
│
├── config/
│   ├── config.example.php      # Safe configuration template (tracked in Git)
│   ├── config.php              # Server-specific active config (ignored in Git)
│   └── database.php            # Singleton PDO database connection factory
│
├── app/
│   ├── bootstrap.php           # Autoloader, secure session, CSRF and error handler
│   ├── Controllers/            # Catalog, Cart, Checkout, and Admin controllers
│   ├── Models/                 # Product, Category, Brand, Variant, Order models
│   ├── Services/
│   │   ├── Router.php          # High-performance regex URL router
│   │   ├── CartService.php     # Session cart and server-side calculation engine
│   │   ├── SeoService.php      # Meta tags, Schema.org JSON-LD & dynamic settings
│   │   ├── AuthService.php     # Admin authentication & session security
│   │   ├── ImageUploader.php   # Secure file upload & MIME validation
│   │   └── ErrorHandler.php    # Production error logging to storage/logs/app.log
│   ├── Helpers/
│   │   └── functions.php       # Sanitization, CSRF, XSS escaping, BDT currency formatter
│   └── Middleware/
│       ├── CsrfMiddleware.php  # CSRF validation middleware
│       └── AdminAuthMiddleware.php # Admin access control middleware
│
├── admin/                      # Administration dashboard & CRUD views
│   └── views/
│
├── views/                      # Customer-facing storefront views
│   ├── storefront/             # Home, Shop, Search, Cart, Checkout, Order Success
│   └── catalog/                # Product details, Category, Brand, 404
│
├── assets/                     # Frontend styles, JavaScript, and fonts
│   ├── css/
│   └── js/
│
├── uploads/                    # Product and category image uploads
│   └── .htaccess               # Disables PHP script execution in uploads
│
└── storage/                    # Logs and cache
    ├── .htaccess               # Denies all HTTP access
    ├── logs/
    └── cache/
```

---

### Step-by-Step Hostinger Shared Hosting Deployment

#### 1. Upload Project Files
1. Log in to **Hostinger hPanel** (or cPanel).
2. Open **File Manager** and navigate to `public_html` (or your chosen subdomain directory).
3. Upload the project repository files to `public_html/`.
4. Ensure hidden files (such as root `.htaccess`, `uploads/.htaccess`, and `storage/.htaccess`) are properly uploaded.

#### 2. Create MySQL Database
1. In Hostinger hPanel, navigate to **Databases** -> **MySQL Databases**.
2. Create a new database (e.g. `u123456789_nafrobd`).
3. Create a database user with a secure password.
4. Grant the user **All Privileges** on the created database.

#### 3. Import Database Schema
1. Click **Enter phpMyAdmin** for your new database.
2. Select your database from the left sidebar.
3. Click the **Import** tab.
4. Select `database.sql` from your local machine and click **Go** (or **Import**).
5. If migrating an existing database from Phase 5 to Phase 6, execute `database/migrations/phase6_order_token_migration.sql`.

#### 4. Configure `config/config.php`
1. Copy `config/config.example.php` to `config/config.php` (or edit existing `config/config.php`).
2. Update the database credentials:
   ```php
   'db' => [
       'host' => 'localhost',
       'port' => 3306,
       'database' => 'u123456789_nafrobd',
       'username' => 'u123456789_nafro_user',
       'password' => 'YOUR_STRONG_DATABASE_PASSWORD',
       'charset' => 'utf8mb4',
   ],
   ```
3. Set production flags:
   ```php
   'app_env' => 'production',
   'app_debug' => false,
   'app_url' => 'https://nafrobd.com', // Replace with your actual domain
   ```

#### 5. Verify Directory Permissions
* Ensure `uploads/` directory has `0755` permissions.
* Ensure `storage/` and `storage/logs/` have `0755` permissions.

#### 6. Default Admin Login
* **URL:** `https://yourdomain.com/admin/login`
* **Default Username:** `admin@nafrobd.com`
* **Default Password:** `AdminPassword#2026` *(Change immediately upon first login)*

---

### Payment Options (Phase 6 Scope)

* **Cash on Delivery (COD):** Default enabled across all 64 districts of Bangladesh.
* **bKash Personal (Send Money):** Manual payment instructions with transaction ID entry.
* *Note: Automated bKash Merchant Payment Gateway API integration is scheduled for Phase 7.*

---

### License & Purity Guarantee

&copy; NafroBD — All Rights Reserved. Pure Food & Traditional Crafts in Bangladesh.
