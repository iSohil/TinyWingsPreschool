# Tiny Wings Preschool — Website

A complete, professional PHP website for **Tiny Wings Preschool**, Anand, Gujarat.

## 📁 Project Structure

```
tinywings-preschool/
├── index.php               ← Homepage
├── about.php               ← About the school
├── programs.php            ← All programs (Playgroup, Nursery, Jr.KG, Sr.KG)
├── admissions.php          ← Admission enquiry form + process
├── fees.php                ← Fee structure
├── gallery.php             ← Photo gallery
├── contact.php             ← Contact page + form
├── process_admission.php   ← Handles admission form submission
├── process_contact.php     ← Handles contact form submission
├── .htaccess               ← Apache config (security, caching, rewrites)
│
├── includes/
│   ├── config.php          ← Site configuration & helpers
│   ├── header.php          ← Top bar + navbar (included on all pages)
│   └── footer.php          ← Footer + WhatsApp button (included on all pages)
│
└── assets/
    ├── css/style.css       ← Custom stylesheet (Bootstrap 5 + brand theme)
    ├── js/main.js          ← JavaScript (AOS, counters, validation)
    └── images/
        └── gallery/        ← Upload school photos here
```

## 🚀 Hosting Instructions

### Requirements
- PHP 7.4 or higher
- Apache web server with `mod_rewrite` enabled
- `mail()` function enabled on server (for contact forms)

### Steps to Deploy

1. **Upload** the entire `tinywings-preschool/` folder to your hosting server's `public_html` or `www` directory.

2. **Configure domain** in `.htaccess`:
   - Uncomment the HTTPS redirect lines once SSL is installed
   - Uncomment the www → non-www redirect and update the domain

3. **Update `includes/config.php`** if needed:
   - Verify `CONTACT_EMAIL`, `CONTACT_PHONE`, `WHATSAPP_NUMBER`
   - Update `FACEBOOK_URL`, `INSTAGRAM_URL`, `YOUTUBE_URL` with actual profile URLs
   - Update `SITE_URL` if using subdirectory (e.g., `/tinywings`)

4. **Create the logs directory** (optional, for PHP error logging):
   ```
   mkdir logs
   chmod 755 logs
   ```

5. **SMTP Mail** (optional upgrade):
   - The site uses PHP's built-in `mail()` function by default
   - For reliable delivery, integrate PHPMailer with your hosting SMTP credentials in `includes/config.php` → `sendMail()` function

6. **Add Photos** to Gallery:
   - Upload images to `assets/images/gallery/`
   - Edit `gallery.php`: replace placeholder items with `<img>` tags using `data-src` attribute for lightbox

### Social Media URLs
Update these in `includes/config.php`:
```php
define('FACEBOOK_URL',  'https://facebook.com/TinyWings');
define('INSTAGRAM_URL', 'https://instagram.com/tinywingsanand');
define('YOUTUBE_URL',   'https://youtube.com/tinywingsanand');
```

## ✨ Features

- ✅ Fully responsive (mobile, tablet, desktop)
- ✅ Professional brand colors matching Tiny Wings logo
- ✅ WhatsApp floating button (+919574025139)
- ✅ Admission enquiry form with email notifications
- ✅ Contact form with CSRF protection
- ✅ Clean URLs via `.htaccess`
- ✅ Security headers
- ✅ Browser caching + GZIP compression
- ✅ AOS scroll animations
- ✅ Counter animations on stats
- ✅ Gallery with filter and lightbox
- ✅ Google Maps embed
- ✅ 7 pages: Home, About, Programs, Fees, Admissions, Gallery, Contact
- ✅ NEP 2020 aligned content
- ✅ Fee structure table (2025-26)
- ✅ Age eligibility chart (2026-27 admissions)

## 📞 Contact Details Used

| Field | Value |
|-------|-------|
| School | Tiny Wings Preschool |
| Principal | Mrs. Shailja Vohra |
| Phone | +91 95740 25139 |
| Email | admin@tinywingspreschool.com |
| WhatsApp | +919574025139 |
| Address | 93, Sahil Park, Behind Masjid-e-zuber, Near Salatiya Railway Crossing, Anand – 388001 |
| Facebook | Tiny Wings |
| Instagram | tinywingsanand |
| YouTube | tinywingsanand |

---
*Built with ❤️ for tiny learners — Anand, Gujarat*
