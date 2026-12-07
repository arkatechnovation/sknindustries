# .htaccess.live Changes

Scope: generated `.htaccess.live` from `r.htaccess` for live cPanel/Apache use. Originals `.htaccess` and `r.htaccess` were not edited, deleted, or renamed.

## Step 1 Audit

### r.htaccess Redirect/Rewrite Rules

```text
14: RewriteCond %{QUERY_STRING} (^|&)b=[^&]+(&|$) [NC]
15: RewriteRule ^ - [G,L]
18: RewriteCond %{HTTPS} off
19: RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
22: RewriteCond %{HTTP_HOST} !^www\. [NC]
23: RewriteRule ^ https://www.%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
30: RewriteCond %{REQUEST_FILENAME} !-f
31: RewriteCond %{REQUEST_FILENAME} !-d
32: RewriteRule ^([^/]+)/.+$ /$1 [R=301,L]
35: RewriteRule ^product-details-(.+)$ corrugatedBox.php/$1 [L,QSA,NC]
36: RewriteRule ^categories-details-(.+)$ pp-corugatedbox.php/$1 [L,QSA,NC]
37: RewriteRule ^blog-detail-(.+)$ blog-1.php/$1 [L,QSA,NC]
40: Redirect 301 /blog-detail-why-choose-professional-plywood-pallets-manufacturers- /blog-detail-why-choose-professional-plywood-pallets-manufacturers
42: Redirect 301 /blog-detail-Corrugated-Boxes-Manufacturers,-Ensuring-Safe-and-Eco-Friendly-Packaging /blog-detail-corrugated-boxes-manufacturers-ensuring-safe-and-eco-friendly-packaging
44: Redirect 301 blog-detail-skn-industries-%E2%80%94-an-ace-when-it-comes-to-plywood-pallets-manufacturers /blog-detail-skn-industries-an-ace-when-it-comes-to-plywood-pallets-manufacturers
46: Redirect 301 /blog-detail-What-Are-Plywood-Pallets-Manufacturers%E2%80%82and-Why-Are-They-in-High-Demand /blog-detail-what-are-plywood-pallets-manufacturers-and-why-are-they-in-high-demand
49: Redirect 301 /product-details-Corrugated-Boxes-Manufacturers /product-details-corrugated-box-manufacturer
51: Redirect 301 /product-details-Corrugated-Boxes /product-details-corrugated-box-manufacturer
53: Redirect 301 /product-details-plywood-pallet /product-details-plywood-pallet-manufacturers
55: Redirect 301 /product-details-eucalyptus-pallet /product-details-eucalyptus-pallet-manufacturer
58: Redirect 301 /categories-details-Packaging-Consumables /categories-details-packaging-consumables
59: Redirect 301 /categories-details-Strapping-Tools /categories-details-strapping-tools
60: Redirect 301 /categories-details-Corrugated-Boxes-%26-Corrugator /categories-details-corrugated-boxes-&-corrugator
61: Redirect 301 /categories-details-Wooden-Packaging-Boxes /categories-details-wooden-packaging-boxes
62: Redirect 301 /categories-details-PolyPropylene-(PP)-Strap /categories-details-polypropylene-(pp)-strap
63: Redirect 301 /categories-details-Angle-Edge-Protector /categories-details-angle-edge-protector
64: Redirect 301 /categories-details-Corrugated-Boxes-&-Corrugator /categories-details-corrugated-boxes-&-corrugator
65: Redirect 301 /categories-details-Shrink-Wrapping /categories-details-shrink-wrapping
66: Redirect 301 /categories-details-Industrial-Tapes /categories-details-industrial-tapes
67: Redirect 301 /categories-details-Packaging-Tapes /categories-details-packaging-tapes
68: Redirect 301 /categories-details-Wooden-Pallets-Manufacturers /categories-details-wooden-pallets-manufacturers
70: Redirect 301 /categories-details-Stretch-Wrapping /categories-details-stretch-wrapping
72: Redirect 301 /pinewoodPallet /product-details-pinewood-pallet
76: RewriteCond %{REQUEST_FILENAME} !-d
77: RewriteCond %{REQUEST_FILENAME}.php -f
78: RewriteRule ^([^\.]+)$ $1.php [L]
```

### Diff Table: Local .htaccess vs r.htaccess

| Area | Only/Different in `.htaccess` local | Only/Different in `r.htaccess` live |
|---|---|---|
| `?b=` handling | `RewriteRule ^ - [L]` bypasses request | `RewriteRule ^ - [G,L]` returns 410 Gone |
| HTTPS | localhost-only HTTPS avoidance | force HTTPS 301 |
| WWW | no live www force; localhost safe | force www 301 |
| Extra path redirect | refined target `%1$1` with `NE` | simpler `/ $1` style target |
| Dynamic routes | `?slug=$1` query style | `PATH_INFO` style: `file.php/$1` |
| Blog redirect typo | source path has leading `/` | one source path missing leading `/` |
| cPanel PHP handler | not present | present: `AddHandler application/x-httpd-ea-php82` |
| Sensitive file deny syntax | `Require all denied` | old `Order Allow,Deny` / `Deny from all` |

### Potential Redirect Chains / Loops

- `r.htaccess` can create a two-hop canonical redirect:
  - `http://sknindustries.com/x` -> `https://sknindustries.com/x` -> `https://www.sknindustries.com/x`
- `.htaccess.live` combines HTTPS + www into one hop.
- Cloudflare risk: if Cloudflare SSL mode is `Flexible`, HTTPS redirects can loop. Use `Full` or `Full (strict)`.

## Applied Changes In .htaccess.live

### 1. Typo Fix

Before:

```apache
Redirect 301 blog-detail-skn-industries-%E2%80%94-an-ace-when-it-comes-to-plywood-pallets-manufacturers /blog-detail-skn-industries-an-ace-when-it-comes-to-plywood-pallets-manufacturers
```

After:

```apache
Redirect 301 /blog-detail-skn-industries-%E2%80%94-an-ace-when-it-comes-to-plywood-pallets-manufacturers /blog-detail-skn-industries-an-ace-when-it-comes-to-plywood-pallets-manufacturers
```

Why: `Redirect` source paths should start with `/`. No other missing-slash Redirect source remains in `.htaccess.live`.

### 2. HTTPS + WWW Single Hop

Before:

```apache
RewriteCond %{HTTPS} off
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

RewriteCond %{HTTP_HOST} !^www\. [NC]
RewriteRule ^ https://www.%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

After:

```apache
RewriteCond %{HTTPS} off [OR]
RewriteCond %{HTTP_HOST} !^www\. [NC]
RewriteRule ^ https://www.sknindustries.com%{REQUEST_URI} [L,R=301]
```

Why: avoids two-hop redirects and forces final live domain.

### 3. `?b=` Handling

Before:

```apache
RewriteCond %{QUERY_STRING} (^|&)b=[^&]+(&|$) [NC]
RewriteRule ^ - [G,L]
```

After:

```apache
RewriteCond %{QUERY_STRING} (^|&)b= [NC]
RewriteRule ^ - [G,L]
```

Why: applies 410 only when the `b` query parameter exists.

### 4. Extra Path Redirect Safety

Kept the existing `r.htaccess` safety conditions:

```apache
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^([^/]+)/.+$ /$1 [R=301,L]
```

Why: avoids redirecting real files/folders such as admin files, CSS, JS, images, or uploads.

### 5. Sensitive File Protection Syntax

Before:

```apache
<FilesMatch "\.(htaccess|htpasswd|ini|log|sh)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>
```

After:

```apache
<FilesMatch "\.(htaccess|htpasswd|ini|log|sh)$">
    Require all denied
</FilesMatch>
```

Why: Apache 2.4-compatible syntax. Confirmed it remains inside `<FilesMatch>`.

### 6. Security Block

Added:

```apache
Options -Indexes
<FilesMatch "\.(bak|sql|log|ini|sh|env|old|orig)$">
    Require all denied
</FilesMatch>
```

Why: blocks backup/sensitive artifacts and directory listing. It does not block `robots.txt`, `llms.txt`, `sitemap.xml`, or `.php` pages.

### 7. cPanel PHP Handler

Preserved in same bottom section:

```apache
<IfModule mime_module>
  AddHandler application/x-httpd-ea-php82 .php .php8 .phtml
</IfModule>
```

### 8. Security Headers

Before:

```apache
Header set X-Content-Type-Options "nosniff"
Header set X-Frame-Options "SAMEORIGIN"
Header set X-XSS-Protection "1; mode=block"
```

After:

```apache
Header set X-Content-Type-Options "nosniff"
Header set X-Frame-Options "SAMEORIGIN"
Header set X-XSS-Protection "1; mode=block"
Header set Referrer-Policy "strict-origin-when-cross-origin"
```

HSTS was not added.

## Preserved Rules

- `r.htaccess` Redirect/RewriteRule directives: 29
- `.htaccess.live` Redirect/RewriteRule directives: 28
- Difference is expected because two HTTPS/www RewriteRules were intentionally consolidated into one by request.
- SEO routing/redirect/clean-URL rules excluding HTTPS/www canonicalization: 27/27 present in `.htaccess.live`.
- Unchanged exact Redirect/RewriteRule directives: 26
- Changed by request: 1 typo-fixed Redirect source, and HTTPS/www canonicalization rewrite.

## Live Curl Test List

Use these after uploading `.htaccess.live` as live `.htaccess`.

```bash
curl -I https://www.sknindustries.com/blog-detail-why-choose-professional-plywood-pallets-manufacturers-
# Expected: 301 -> /blog-detail-why-choose-professional-plywood-pallets-manufacturers

curl -I https://www.sknindustries.com/blog-detail-Corrugated-Boxes-Manufacturers,-Ensuring-Safe-and-Eco-Friendly-Packaging
# Expected: 301 -> /blog-detail-corrugated-boxes-manufacturers-ensuring-safe-and-eco-friendly-packaging

curl -I https://www.sknindustries.com/blog-detail-skn-industries-%E2%80%94-an-ace-when-it-comes-to-plywood-pallets-manufacturers
# Expected: 301 -> /blog-detail-skn-industries-an-ace-when-it-comes-to-plywood-pallets-manufacturers

curl -I https://www.sknindustries.com/blog-detail-What-Are-Plywood-Pallets-Manufacturers%E2%80%82and-Why-Are-They-in-High-Demand
# Expected: 301 -> /blog-detail-what-are-plywood-pallets-manufacturers-and-why-are-they-in-high-demand

curl -I https://www.sknindustries.com/product-details-Corrugated-Boxes-Manufacturers
# Expected: 301 -> /product-details-corrugated-box-manufacturer

curl -I https://www.sknindustries.com/product-details-Corrugated-Boxes
# Expected: 301 -> /product-details-corrugated-box-manufacturer

curl -I https://www.sknindustries.com/product-details-plywood-pallet
# Expected: 301 -> /product-details-plywood-pallet-manufacturers

curl -I https://www.sknindustries.com/product-details-eucalyptus-pallet
# Expected: 301 -> /product-details-eucalyptus-pallet-manufacturer

curl -I https://www.sknindustries.com/categories-details-Packaging-Consumables
# Expected: 301 -> /categories-details-packaging-consumables

curl -I https://www.sknindustries.com/categories-details-Strapping-Tools
# Expected: 301 -> /categories-details-strapping-tools

curl -I https://www.sknindustries.com/categories-details-Corrugated-Boxes-%26-Corrugator
# Expected: 301 -> /categories-details-corrugated-boxes-&-corrugator

curl -I https://www.sknindustries.com/categories-details-Wooden-Packaging-Boxes
# Expected: 301 -> /categories-details-wooden-packaging-boxes

curl -I https://www.sknindustries.com/categories-details-PolyPropylene-(PP)-Strap
# Expected: 301 -> /categories-details-polypropylene-(pp)-strap

curl -I https://www.sknindustries.com/categories-details-Angle-Edge-Protector
# Expected: 301 -> /categories-details-angle-edge-protector

curl -I https://www.sknindustries.com/categories-details-Corrugated-Boxes-&-Corrugator
# Expected: 301 -> /categories-details-corrugated-boxes-&-corrugator

curl -I https://www.sknindustries.com/categories-details-Shrink-Wrapping
# Expected: 301 -> /categories-details-shrink-wrapping

curl -I https://www.sknindustries.com/categories-details-Industrial-Tapes
# Expected: 301 -> /categories-details-industrial-tapes

curl -I https://www.sknindustries.com/categories-details-Packaging-Tapes
# Expected: 301 -> /categories-details-packaging-tapes

curl -I https://www.sknindustries.com/categories-details-Wooden-Pallets-Manufacturers
# Expected: 301 -> /categories-details-wooden-pallets-manufacturers

curl -I https://www.sknindustries.com/categories-details-Stretch-Wrapping
# Expected: 301 -> /categories-details-stretch-wrapping

curl -I https://www.sknindustries.com/pinewoodPallet
# Expected: 301 -> /product-details-pinewood-pallet

curl -I http://sknindustries.com/about
# Expected: 301 -> https://www.sknindustries.com/about

curl -I "https://www.sknindustries.com/about?b=test"
# Expected: 410 Gone
```

## Risks / Doubts To Review

- Cloudflare Flexible SSL can loop with HTTPS redirects. Use Full or Full(strict).
- The extra path redirect rule is inherited from `r.htaccess`; it is intentionally preserved. It has file/folder safety conditions.
- The dynamic SEO routes remain exactly in `PATH_INFO` style, as requested:
  - `corrugatedBox.php/$1`
  - `pp-corugatedbox.php/$1`
  - `blog-1.php/$1`
