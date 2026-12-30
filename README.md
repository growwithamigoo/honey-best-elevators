# Honey Best Elevators — Official Website

Multi-page PHP, HTML5, and Bootstrap 5 website built for **Honey Best Elevators**, Srinagar Colony, Vijayawada (**+91 94418 47747**).

## Pages Included
- `index.php` — Home page with hero banner, quick quote form, trust metrics, featured elevators, 4-step process & testimonials
- `about.php` — Company story, 6-layer IS-14665 safety architecture & Vijayawada/AP service network
- `products.php` — All 6 elevator types with technical specifications, cabin finishes & quote deep-links
- `services.php` — Installation, Modernization, 24/7 Emergency Breakdown & Comprehensive vs. Non-Comprehensive AMC plans
- `projects.php` — Filterable Vijayawada project gallery with Bootstrap lightbox preview
- `contact.php` — Validated PHP quote & inquiry form, Srinagar Colony address, Google Maps embed & FAQ accordion

## Running Locally
Start PHP's built-in development server from this directory:

```bash
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

## Form Submissions
Submitted inquiries from `index.php` and `contact.php` are validated server-side (with CSRF & honeypot protection), saved to `data/inquiries.json` (protected via `data/.htaccess` on Apache/cPanel), and configured to send email notifications when hosted on a live server.
