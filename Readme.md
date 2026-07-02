# Restore Holistic Remedies – Setup Guide

## Requirements
- PHP 8.0+
- MySQL 8.0+
- A Cloudinary account (free tier works)
- Apache/Nginx with `mod_rewrite` or equivalent

---

## 1. Database Setup

```bash
mysql -u root -p < schema.sql
```

This creates the `restore_holistic` database and seeds 4 sample products.

---

## 2. Configuration

Edit **`includes/config.php`**:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'restore_holistic');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');

define('CLOUDINARY_CLOUD_NAME', 'your_cloud_name');
define('CLOUDINARY_API_KEY',    'your_api_key');
define('CLOUDINARY_API_SECRET', 'your_api_secret');

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', password_hash('your_secure_password', PASSWORD_DEFAULT));
```

---

## 3. Hero Image

Replace the Unsplash placeholder in `index.php` with your family portrait:

```php
// In index.php, replace both <img src="..."> hero image tags with your Cloudinary URL:
src="https://res.cloudinary.com/YOUR_CLOUD/image/upload/your-family-photo.jpg"
```

Or upload the image via the admin panel and use the resulting URL.

---

## 4. Admin Panel

Navigate to `/admin/login.php` and sign in with the credentials you set in `config.php`.

From the admin panel you can:
- **Add / Edit / Delete** products
- **Publish / Unpublish** products
- Upload product images (automatically stored in Cloudinary)

---

## 5. Project Structure

```
/
├── index.php               ← Landing page
├── schema.sql              ← Database schema + seed data
├── includes/
│   ├── config.php          ← DB & Cloudinary credentials
│   ├── db.php              ← PDO connection
│   ├── cloudinary.php      ← Upload/delete helpers
│   └── auth.php            ← Session, CSRF, login guards
├── api/
│   ├── products.php        ← GET all published products (JSON)
│   └── product.php         ← GET single product by ?id= (JSON)
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── index.php           ← Dashboard
│   ├── products.php        ← Product list
│   ├── add-product.php
│   ├── edit-product.php    ← (extend from add-product pattern)
│   ├── delete-product.php
│   ├── toggle-product.php
│   └── partials/nav.php
```

---

## 6. Security Notes

- Change `ADMIN_PASS` before deploying to production.
- Enable HTTPS so session cookies are marked `Secure`.
- All DB queries use PDO prepared statements — SQL injection safe.
- CSRF tokens protect all admin POST actions.
- Admin pages redirect to login if session is expired (1 hour timeout).

---

## Customization

- **Hero image**: swap the `<img>` `src` in `index.php` (desktop) and the mobile `<img>` tag.
- **Social links**: update the `href="#"` anchors in the mobile hero section.
- **Brand colors**: `--lavender-bg`, `--lavender-btn` CSS variables at the top of `index.php`.
- **Font**: currently Playfair Display (serif) + Inter (sans). Change the Google Fonts import to swap.