# Kantha Rice Millet N Poha — Website

## 🚀 Quick Installation Guide

### Requirements
- PHP 7.4+ (PHP 8.x recommended)
- MySQL 5.7+ or MariaDB 10.3+
- Apache with mod_rewrite enabled
- XAMPP / WAMP / LAMP / cPanel hosting

---

### Step 1: Upload Files
Copy the entire `kantha-website/` folder to your server:
- **XAMPP**: `C:/xampp/htdocs/kantha-website/`
- **WAMP**: `C:/wamp64/www/kantha-website/`
- **cPanel**: Upload to `public_html/` folder

---

### Step 2: Create Database
1. Open **phpMyAdmin**
2. Create a new database named `kantha_db`
3. Select it, then click **Import** tab
4. Upload `install.sql` from this folder
5. Click **Go**

---

### Step 3: Configure Settings
Open `config/config.php` and update:

```php
define('DB_HOST', 'localhost');      // Usually localhost
define('DB_USER', 'root');           // Your DB username
define('DB_PASS', '');               // Your DB password
define('DB_NAME', 'kantha_db');      // Database name

define('SITE_URL', 'http://localhost/kantha-website'); // Your site URL
define('WA_NUMBER', '919080705064'); // WhatsApp number with country code (no +)

define('ADMIN_USER', 'admin');       // Admin login username
define('ADMIN_PASS', 'kantha@2025'); // ⚠️ CHANGE THIS in production!
```

---

### Step 4: Access Your Site
- **Home Page**: `http://localhost/kantha-website/`
- **Admin Panel**: `http://localhost/kantha-website/admin/login.php`
  - Username: `admin`
  - Password: `kantha@2025`

---

## 📁 File Structure
```
kantha-website/
├── index.php              ← Home page
├── install.sql            ← Database setup (import once)
├── .htaccess              ← Apache URL rewriting
├── config/
│   └── config.php         ← ⚠️ Edit this first!
├── includes/
│   ├── db.php             ← Database connection
│   ├── header.php         ← HTML head + opening tags
│   ├── navbar.php         ← Navigation bar
│   └── footer.php         ← Footer + closing tags
├── pages/
│   ├── products.php       ← All products with filter
│   ├── product-detail.php ← Single product + reviews
│   ├── about.php          ← About page
│   └── contact.php        ← Contact page
├── admin/
│   ├── login.php          ← Admin login
│   ├── dashboard.php      ← Admin dashboard
│   ├── products.php       ← Manage products
│   ├── gallery.php        ← Manage gallery images
│   ├── site-reviews.php   ← Homepage carousel reviews
│   ├── product-reviews.php← Product page reviews
│   ├── messages.php       ← Contact form messages
│   ├── content-hero.php   ← Edit Hero section
│   ├── content-whyus.php  ← Edit Why Us section
│   ├── content-about.php  ← Edit About section
│   ├── content-contact.php← Edit Contact info
│   └── content-footer.php ← Edit Footer
├── assets/
│   ├── css/style.css      ← Main stylesheet
│   ├── css/admin.css      ← Admin stylesheet
│   └── js/script.js       ← Main JavaScript
└── uploads/               ← Product & gallery uploads
```

---

## 🎨 Admin Panel Features
1. **Products** — Add/edit/delete products with images, toggle active/inactive
2. **Gallery** — Upload up to 25 gallery images
3. **Site Reviews** — Manage homepage customer review carousel
4. **Product Reviews** — View & delete per-product reviews
5. **Messages** — View contact form submissions
6. **Site Content** — Edit all text sections live:
   - Hero Banner, Why Us, About, Contact Info, Footer

---

## 🔒 Security Notes for Production
1. Change `ADMIN_PASS` in `config/config.php`
2. Enable HTTPS in `.htaccess` (uncomment the redirect lines)
3. Set proper file permissions: `chmod 755` for directories, `chmod 644` for files
4. The `uploads/` folder should be `chmod 755`

---

## 📞 Support
WhatsApp: +91 90807 05064  
