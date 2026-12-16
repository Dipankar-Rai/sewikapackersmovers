# VP Max Packers & Movers — Project Baseline & Restoration Reference

**Baseline snapshot: 2026-08-12** · CodeIgniter 3.1.4 · 343 tracked source files

> **Purpose of this document.** This is a complete description of the project *as it exists
> right now*. If something is changed later and you need to put it back the way it was, this
> document plus [`baseline-manifest.sha256`](baseline-manifest.sha256) tells you (a) exactly
> which files changed, and (b) what the original values were.
>
> **Keep this document and the manifest together.** If you make an intentional change, record
> it in §14 and regenerate the manifest (§2.4) so the baseline stays meaningful.

---

## Table of contents

| § | Section |
|---|---|
| 1 | Snapshot metadata |
| 2 | **How to detect and undo changes** |
| 3 | Directory structure |
| 4 | Configuration baseline (verbatim) |
| 5 | Branding block baseline (verbatim) |
| 6 | Route table baseline (verbatim, all 81) |
| 7 | `.htaccess` baseline (verbatim) |
| 8 | How the site renders a page |
| 9 | Module-by-module reference |
| 10 | Business data hardcoded in PHP |
| 11 | Database schema |
| 12 | Credentials register |
| 13 | Known issues **present at baseline** |
| 14 | Change log |

---

## 1. Snapshot metadata

| Item | Value at baseline |
|---|---|
| Snapshot date | 2026-08-12 |
| Framework | CodeIgniter **3.1.4** (`system/core/CodeIgniter.php:58`) |
| HMVC | Wiredesignz Modular Extensions **5.5** (`application/third_party/MX/`) |
| Tracked source files | **343** (PHP, JS, CSS, HTML, XML, TXT, .htaccess) |
| Untracked CI core | 172 PHP files under `system/` — stock 3.1.4, do not edit |
| Untracked vendor assets | 84 files under `assets/js`, `assets/css`, `assets/admin` |
| Binary assets | 283 files under `assets/images`, `assets/img`, `assets/uploads` (~62 MB) |
| Live domain | `https://vpmaxpackersandmovers.com` |
| Database | `u743086279_vpmaxdb` (MySQL, `mysqli`) |
| Public routes | 81 |
| Public modules | 11 |
| Admin modules | 15 |

The manifest deliberately excludes `system/` (stock framework), vendor JS/CSS libraries, and
binary media — those are either replaceable from upstream or too large to hash usefully. If you
edit anything in `system/`, note it in §14, because nothing else will catch it.

---

## 2. How to detect and undo changes

### 2.1 Check what changed since baseline

From the project root (`c:\xampp\htdocs\courier`), in Git Bash:

```bash
sha256sum -c baseline-manifest.sha256 --quiet
```

- **No output** → nothing has changed. Every tracked file matches the baseline.
- Any line printed → that file has been modified. Example:
  `./application/config/routes.php: FAILED`
- `FAILED open or read` → the file was **deleted or renamed**.

To list only the changed filenames:

```bash
sha256sum -c baseline-manifest.sha256 --quiet 2>/dev/null | cut -d: -f1
```

### 2.2 Find files added since baseline

```bash
find . -type f \( -name "*.php" -o -name "*.js" -o -name "*.css" -o -name "*.html" \
  -o -name ".htaccess" -o -name "*.txt" -o -name "*.xml" \) \
  -not -path "./assets/js/*" -not -path "./assets/css/*" -not -path "./assets/admin/*" \
  -not -path "./system/*" -not -name "baseline-manifest.sha256" | sort > /tmp/now.txt
cut -d' ' -f3 baseline-manifest.sha256 | sort > /tmp/base.txt
comm -23 /tmp/now.txt /tmp/base.txt
```

### 2.3 Restore a changed value

1. Run §2.1 to identify the changed file.
2. Find that file in §9 (what it does), and in §4–§7 or §10 if it holds baseline values
   reproduced verbatim in this document.
3. Put the original value back, then re-run §2.1 to confirm the file's hash matches again.

If the file's original contents are **not** reproduced in this document (most view files, for
example), this document tells you what the file is responsible for, but you will need your own
backup or the hosting provider's snapshot to recover its exact text. **This document is a
reference, not a full backup — keep real backups too.**

### 2.4 Re-baseline after an intentional change

```bash
find . -type f \( -name "*.php" -o -name "*.js" -o -name "*.css" -o -name "*.html" \
  -o -name ".htaccess" -o -name "*.txt" -o -name "*.xml" \) \
  -not -path "./assets/js/*" -not -path "./assets/css/*" -not -path "./assets/admin/*" \
  -not -path "./system/*" -not -name "baseline-manifest.sha256" \
  | sort | xargs sha256sum > baseline-manifest.sha256
```

Then add a row to §14 describing what you changed and why.

> **Strong recommendation:** run `git init` in this folder. Git does everything above
> automatically and stores the actual previous contents, which a hash manifest cannot.
> The manifest is a stopgap because this project is not currently under version control.

---

## 3. Directory structure

```
c:\xampp\htdocs\courier\
├── .htaccess                     HTTPS + canonical host redirect, CI rewrite, deflate
├── index.php                     Front controller  → application/
├── admin-area-panel.php          Front controller  → admin/
├── robots.txt
├── oldwebsiteJuly2025.zip        17 MB archive of the previous flat-PHP site
├── DOCUMENTATION.md              this file
├── baseline-manifest.sha256      SHA-256 of all 343 tracked files
│
├── system/                       CodeIgniter 3.1.4 core — stock, do not edit
│
├── application/                  PUBLIC SITE
│   ├── config/                   autoload, config, database, routes, constants, …
│   ├── core/                     MY_Loader.php, MY_Router.php (6-line MX shims)
│   ├── third_party/MX/           Modular Extensions 5.5  ← branding lives here (§5)
│   ├── helpers/ hooks/ libraries/ language/ logs/ cache/    (all empty but present)
│   ├── views/errors/             CI error templates
│   └── modules/
│       ├── template/             layouts, header, navigation, footer, sitemap generator
│       ├── home/                 homepage, search, 404, legacy redirect map
│       ├── about/                13 static content pages
│       ├── services/             10 service pages
│       ├── packers_movers/       city/state SEO engine + data/*.php (44 files)
│       ├── slimcity/             14 service×city page generators
│       ├── contacts/             all form endpoints
│       ├── reviews/              customer reviews, pagination, submission
│       ├── blog/                 blog list + single post
│       ├── gallery/              photo gallery
│       └── places/               Google Places autocomplete proxy
│
├── admin/                        ADMIN PANEL (own CI app)
│   ├── config/ core/ third_party/MX/
│   └── modules/
│       ├── app/                  AngularJS shell + JS aggregation + router (main.js)
│       ├── login/                authentication, change password
│       ├── dashboard/            count cards
│       ├── blog/ city/ branches/ contact/ newsletter/ reviews/
│       └── gallery/ album/ offers/ logs/
│
└── assets/
    ├── css/      440 KB   bootstrap.min.css, all.min.css, style.css
    ├── js/       1.2 MB   jquery 3.7.1, bootstrap bundle, jquery.form, ng/
    ├── admin/    2.2 MB   AngularJS libs + admin theme
    ├── images/    49 MB   site imagery, incl. images/state/<state>.jpg
    ├── img/      261 KB   logo, favicon
    ├── uploads/   13 MB   blog/ · gallery/ · reviewimg/  (+ thumb/ subfolders)
    └── temp/        0 B   upload staging (emptied after each resize)
```

Every module folder follows `controllers/ · models/ · views/`. Models exist only in
`contacts`, `home`, `reviews` (public) and in every admin module except `app` and `dashboard`.

---

## 4. Configuration baseline (verbatim)

### 4.1 `application/config/config.php`

```php
$config['base_url']               = 'https://vpmaxpackersandmovers.com';
$config['index_page']             = '';
$config['uri_protocol']           = 'REQUEST_URI';
$config['url_suffix']             = '';
$config['language']               = 'english';
$config['charset']                = 'UTF-8';
$config['enable_hooks']           = FALSE;
$config['subclass_prefix']        = 'MY_';
$config['composer_autoload']      = FALSE;
$config['permitted_uri_chars']    = 'a-z 0-9~%.:_\-';
$config['enable_query_strings']   = FALSE;
$config['directory_trigger']      = 'd';
$config['log_threshold']          = 0;
$config['cache_path']             = '';
$config['encryption_key']         = '';          // NOTE: empty
$config['sess_driver']            = 'files';
$config['sess_cookie_name']       = 'ci_session';
$config['sess_expiration']        = 7200;
$config['sess_save_path']         = NULL;
$config['sess_match_ip']          = FALSE;
$config['sess_time_to_update']    = 300;
$config['sess_regenerate_destroy']= FALSE;
$config['cookie_prefix']          = '';
$config['cookie_domain']          = '';
$config['cookie_path']            = '/';
$config['cookie_secure']          = FALSE;
$config['cookie_httponly']        = FALSE;
$config['csrf_protection']        = FALSE;
$config['csrf_cookie_name']       = 'csrf_cookie_name';
```

### 4.2 `admin/config/config.php`

Identical to the above **except**:

```php
$config['index_page']     = 'admin-area-panel.php';
$config['encryption_key'] = 'erg45t4g354g454g43g46g3h56h6h56hrdths@#@$';
```

### 4.3 Autoload

```php
// application/config/autoload.php
$autoload['libraries'] = array();
$autoload['drivers']   = array('cache');
$autoload['helper']    = array('url','form','html','cookie','text');
$autoload['packages'] = $autoload['config'] = $autoload['language'] = $autoload['model'] = array();

// admin/config/autoload.php
$autoload['libraries'] = array('database', 'session');
$autoload['drivers']   = array();
$autoload['helper']    = array('url','text','form');
```

Note the asymmetry: the **admin autoloads the database and session**; the **public site does
not** — public controllers that need the DB call `$this->load->database()` themselves
(`contacts`, `reviews`, `blog`, `gallery`, `services/packers_indore`).

### 4.4 Database — both `application/config/database.php` and `admin/config/database.php`

```php
'hostname' => 'localhost',
'username' => 'u743086279_vpmaxuser',
'password' => <see §12>,
'database' => 'u743086279_vpmaxdb',
'dbdriver' => 'mysqli',
```

### 4.5 Admin routes — `admin/config/routes.php` (complete file)

```php
$route['default_controller']   = 'login';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;
```

---

## 5. Branding block baseline (verbatim)

**File: `application/third_party/MX/Controller.php`, inside `MX_Controller::__construct()`, lines 44–84.**

This is a **vendored third-party library file** that was edited in place. `Template::layoutN()`
merges `$this->comp` into the view data, so every key below becomes a variable available in
every view. This is the highest-value block in the project to have recorded.

```php
$this->comp['phone']        = '9905147891';
$this->comp['phonehtml']    = 'tel:+91 9905147891';
// $this->comp['supportmail'] = 'info@vpmaxpackersandmovers.com';
// $this->comp['replyToMail'] = 'info@vpmaxpackersandmovers.com';
// $this->comp['mail']        = 'info@vpmaxpackersandmovers.com';
// $this->comp['mailhtml']    = "mailto:info@vpmaxpackersandmovers.com";
$this->comp['company3']      = 'Shivam Packers and Movers';
$this->comp['companydomain'] = 'shivammoverspackers.com';

// $this->comp['facebookhtml']  = "https://www.facebook.com/VPMAX.Packers.Movers.Madhya.Pradesh";
// $this->comp['youtubehtml']   = "https://youtube.com/@vpmaxpackersandmovers?si=w87nAct1AzxpiPWo";
// $this->comp['instagramhtml'] = "https://www.instagram.com/vpmaxpackersandmovers?igsh=MWg2dzcxd3BoZjc1eg==";
// $this->comp['twitterhtml']   = "https://x.com/vpmaxpackers?t=opooyR-BeqDQCXw8251aTA&s=09";
// $this->comp['linkedinhtml']  = "";
$this->comp['whatsapphtml']  = "https://wa.me/9905147891";

$this->comp['address']       = "Mirjanhat Sarmaspur Near Khoraget, Goradi road, Bhagalpur, Bihar 812005";
// $this->comp['address1']   = "RH 517, Pink City";
// $this->comp['address2']   = "Scheme No.78 Phase No.1 Indore ";
$this->comp['addressRegion'] = "Sagar";
$this->comp['postalCode']    = "812005";
$this->comp['companystate']  = "Bihar";
$this->comp['themeColor']    = "#e21b22";

// $this->comp['sku'] = "VPMP2789";
// $this->comp['mpn'] = "VPMP7864";
// Review
$this->comp['ratingValue']   = "4.8";
$this->comp['ratingCount']   = "247426";
$this->comp['datePublished'] = "15 july, 2025";
$this->comp['reviewBody']    = "Shivam Packers provided excellent service with their IBA-approved goods insurance. My items were securely moved, affordable, and stress-free.";
$this->comp['reviewperson']  = "Mohamad Ali";
```

**Active keys (15):** `phone`, `phonehtml`, `whatsapphtml`, `company3`, `companydomain`,
`address`, `addressRegion`, `postalCode`, `companystate`, `themeColor`, `ratingValue`,
`ratingCount`, `datePublished`, `reviewBody`, `reviewperson`

**Commented-out keys (13):** `supportmail`, `replyToMail`, `mail`, `mailhtml`, `facebookhtml`,
`youtubehtml`, `instagramhtml`, `twitterhtml`, `linkedinhtml`, `address1`, `address2`, `sku`, `mpn`
— several of these are still referenced by views. See §13, issue **K1**.

⚠️ Because this lives in a vendored library, **updating Modular Extensions will erase all of
the above.** If you ever replace `third_party/MX/`, restore this block from here first.

---

## 6. Route table baseline — `application/config/routes.php` (all 81, verbatim)

```php
$route['default_controller'] = 'home';
$route['404_override'] = 'home/error';
$route['sitemap\.xml'] = 'template/sitemap';
$route['search'] = 'home/search';
$route["photo-gallery"]="gallery/photo_gallery";
$route["video-gallery"]="gallery/video_gallery";
$route["(:any).htm"]="home/error";
$route["infrastructure"]="about/infrastructure";
$route["why-choose-us"]="about/choose";
$route["mission-and-vision"]="about/mission";
$route["faqs"]="about/faq";
$route["privacy-and-policy"]="about/privacy";
$route["terms-and-conditions"]="about/terms";
$route["disclaimer"]="about/disclaimer";
$route["refund-policy"]="about/refund";
$route["certificates"]="about/certificate";
$route["payment-mode"]="about/payment";
$route["branch-address"]="about/branch";
$route["iba-approved-packers"]="about/iba";
$route["avoid-fraud-packers-and-movers"]="about/fraud";
$route["home-relocation"]="services/homeRelocation";
$route["courier-and-cargo"]="services/courier";
$route["luggage-delivery"]="services/luggage";
$route["goods-insurance"]="services/insurance";
$route["office-shifting"]="services/office";
$route["car-transportation-service"]="services/car";
$route["bike-transportation-service"]="services/bike";
$route["domestic-shifting"]="services/domestic";
$route["international-shifting"]="services/international";
$route["household-shifting"]="services/household";
$route["loading-and-unloading"]="services/loading";
$route["local-shifting"]="services/localshifting";
$route["warehouse-and-storage-services"]="services/warehouse";
$route["our-location"]="packers_movers/state";
$route["packers-movers-(:any)-india"]="packers_movers/state_services/$1";
$route["packers-and-movers-indore"]="services/packers_indore";
$route["(:any)-packers-movers-(:any)"]="packers_movers/city/$2/$1";
$route["bihar"]="packers_movers/state_services/bihar";
$route["gurugram"]="packers_movers/state_services/gurugram";
$route["madhya-pradesh"]="packers_movers/state_services/madhya-pradesh";
$route["haryana"]="packers_movers/state_services/haryana";
$route["telangana"]="packers_movers/state_services/telangana";
$route["uttar-pradesh"]="packers_movers/state_services/uttar-pradesh";
$route["nagaland"]="packers_movers/state_services/nagaland";
$route["delhi"]="packers_movers/state_services/delhi";
$route["jharkhand"]="packers_movers/state_services/jharkhand";
$route["maharashtra"] = "packers_movers/state_services/maharashtra";
$route["kerala"] = "packers_movers/state_services/kerala";
$route["tamil-nadu"] = "packers_movers/state_services/tamil-nadu";
$route["west-bengal"] = "packers_movers/state_services/west-bengal";
$route["karnataka"] = "packers_movers/state_services/karnataka";
$route["odisha"] = "packers_movers/state_services/odisha";
$route["rajasthan"] = "packers_movers/state_services/rajasthan";
$route["chandigarh"] = "packers_movers/state_services/chandigarh";
$route["bihar"] = "packers_movers/state_services/bihar";
$route["chhattisgarh"] = "packers_movers/state_services/chhattisgarh";
$route["indore"] = "packers_movers/state_services/indore";
$route["ujjain"] = "packers_movers/state_services/ujjain";
$route["dewas"] = "packers_movers/state_services/dewas";
$route["sagar"] = "packers_movers/state_services/sagar";
$route["jabalpur"] = "packers_movers/state_services/jabalpur";
$route["pune"] = "packers_movers/state_services/pune";
$route["nagpur"] = "packers_movers/state_services/nagpur";
$route["wardha"] = "packers_movers/state_services/wardha";
$route["mumbai"] = "packers_movers/state_services/mumbai";
$route["bhopal"] = "packers_movers/state_services/bhopal";
$route["ghaziabad"] = "packers_movers/state_services/ghaziabad";
$route["gujarat"] = "packers_movers/state_services/gujarat";
$route["packers-movers-from-(:any)-to-(:any)"] = "packers_movers/from_to/$1/$2";
$route['translate_uri_dashes'] = TRUE;
$route["international-service-in-(:any)"]="slimcity/international/$1";
$route["car-transportation-in-(:any)"]="slimcity/carshifting/$1";
$route["bike-relocation-service-in-(:any)"]="slimcity/bikeshifting/$1";
$route["pet-transport-service-in-(:any)"]="slimcity/pet/$1";
$route["domestic-shifting-service-in-(:any)"]="slimcity/domestic/$1";
$route["single-item-transport-service-in-(:any)"]="slimcity/single/$1";
$route["local-packers-and-movers-in-(:any)"]="slimcity/local/$1";
$route["home-shifting-in-(:any)"]="slimcity/home/$1";
$route["office-shifting-in-(:any)"]="slimcity/office/$1";
$route["iba-approved-packers-in-(:any)"] = "slimcity/iba/$1";
```

**Rules that matter if you edit this file:**

- CodeIgniter matches **top to bottom, first match wins**. Adding a broad pattern high in the
  file will shadow everything below it.
- `$route["(:any)-packers-movers-(:any)"] = "packers_movers/city/$2/$1"` — the arguments are
  **swapped on purpose**. URL is `<city>-packers-movers-<state>`, the method signature is
  `city($state, $city)`.
- `bihar` is defined **twice** (identical value) — harmless, the second overwrites the first.
- `$route['translate_uri_dashes'] = TRUE;` sits in the middle of the file. It is a global
  setting; its position is misleading but not a bug.

---

## 7. `.htaccess` baseline (verbatim)

```apache
<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteBase /
  RewriteCond %{HTTPS} off
  RewriteCond %{HTTPS_HOST} !^vpmaxpackersandmovers.com$ [NC]
  RewriteRule ^(.*)$ https://vpmaxpackersandmovers.com/$1 [L,R=301]
  RewriteCond %{HTTP_HOST} !^vpmaxpackersandmovers.com$ [NC]
  RewriteRule ^(.*)$ https://vpmaxpackersandmovers.com/$1 [L,R=301]

  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteRule ^(.*)$ index.php?/$1 [L]
</IfModule>

<IfModule mod_deflate.c>
	AddType x-font/woff .woff
	AddType x-font/ttf .ttf
	AddOutputFilterByType DEFLATE image/svg+xml
	AddOutputFilterByType DEFLATE text/plain
	AddOutputFilterByType DEFLATE text/html
	AddOutputFilterByType DEFLATE text/xml
	AddOutputFilterByType DEFLATE text/css
	AddOutputFilterByType DEFLATE text/javascript
	AddOutputFilterByType DEFLATE application/xml
	AddOutputFilterByType DEFLATE application/xhtml+xml
	AddOutputFilterByType DEFLATE application/rss+xml
	AddOutputFilterByType DEFLATE application/javascript
	AddOutputFilterByType DEFLATE application/x-javascript
	AddOutputFilterByType DEFLATE application/x-font-ttf
	AddOutputFilterByType DEFLATE application/vnd.ms-fontobject
	AddOutputFilterByType DEFLATE font/opentype font/ttf font/eot font/otf
</IfModule>
```

Note: the second `RewriteCond` uses `%{HTTPS_HOST}`, which is **not a real Apache variable**
(the correct one is `%{HTTP_HOST}`). It evaluates as empty, so the condition is always true and
the first rule effectively fires on any non-HTTPS request. Recorded here as baseline behaviour —
this is how it is today, not something to "fix" accidentally.

---

## 8. How the site renders a page

```
Browser
  └─ .htaccess          force HTTPS + canonical host, rewrite to index.php
      └─ index.php      set ENVIRONMENT='production', paths, load system/core/CodeIgniter.php
          └─ MY_Router  match URI against the 81 routes in §6
              └─ Module controller, e.g. Services::office()
                  ├─ build $data: title, description, keywords, module, view_file
                  └─ echo Modules::run('template/layout2', $data)
                      └─ Template controller
                          ├─ $data = array_merge($this->comp, $data)   ← §5 injected here
                          ├─ view: header       (title/meta/JSON-LD)
                          ├─ view: navigation
                          ├─ view: slider       (layout1 only)
                          ├─ view: body  →  loads "$module/$view_file"
                          └─ view: footer
```

**Two applications share one core.** `index.php` runs `application/`; `admin-area-panel.php`
runs `admin/`. The two files are byte-identical CI bootstraps apart from line 30
(`$application_folder`). Each app has its own config, routes, and modules; they share `system/`,
`assets/`, and the same MySQL database.

### The `$data` contract

Every public controller action builds this array before rendering:

| Key | Required | Purpose |
|---|---|---|
| `title` | yes | `<title>`, `og:title` |
| `description` | no | meta description; header supplies a generic fallback if absent |
| `keywords` | no | meta keywords |
| `module` | **yes** | module folder name |
| `view_file` | **yes** | view filename inside that module's `views/` |
| `img` | no | `og:image`; defaults to `assets/images/logo.webp` |
| `city`, `state` | no | drives `geo.placename` / `geo.region` meta |
| `phone`, `phonehtml`, `address` | no | per-branch overrides (see §10) |

`application/modules/template/views/body.php` is the entire dispatch mechanism:

```php
<main>
   <?=$this->load->view("$module/$view_file");?>
</main>
```

### Layouts — `template/controllers/Template.php`

| Layout | Views rendered | Used by |
|---|---|---|
| `layout1` | header + navigation + **slider** + body + footer | homepage only |
| `layout2` | header + navigation + body + footer | everything else |
| `layout3` | **header_error** + navigation + body + footer | **defined but never called** |

---

## 9. Module-by-module reference

### 9.1 `template` — layout and sitemap

| File | Responsibility |
|---|---|
| `controllers/Template.php` | `layout1()`, `layout2()`, `layout3()`; merges `$this->comp` into `$data` |
| `controllers/Sitemap.php` | serves `/sitemap.xml` live on each request |
| `views/locations_list.php` | states shown on `/our-location`; also drives the sitemap |
| `views/header.php` | doctype, all meta, canonical, OG tags, JSON-LD Organization schema, state-code map |
| `views/header_error.php` | trimmed header for `layout3` |
| `views/navigation.php` | top bar + main menu |
| `views/footer.php` | footer links, contact block, social icons |
| `views/body.php` | 2-line module/view dispatcher |
| `views/slider.php`, `slider1.php` | homepage hero |
| `views/allindiabranch.php`, `location.php`, `charges.php`, `process.php`, `call_widget.php` | reusable content partials |

`Sitemap::index()` renders `/sitemap.xml` on every request — nothing is written to disk
and there is no step to run. It lists the fixed pages in `Sitemap::$pages`, every state
uncommented in `views/locations_list.php` that has a route, every city uncommented in
that state's `packers_movers/views/data/{state}.php` (the same cards its state page links),
and every blog post. `lastmod` is the data file's date for state/city pages, the post's
timestamp for blog posts, and the newest page template for the rest.

### 9.2 `home`

| Method | Route | Behaviour |
|---|---|---|
| `index()` | `/` | homepage; the **only** user of `layout1` |
| `search()` | `/search` | renders `search` view |
| `error()` | `404_override` | runs `oldurl_to_newurl()`, then renders `error` view |
| `oldurl_to_newurl()` | — | ~200-line legacy 301 redirect map |

`oldurl_to_newurl()` migrates URLs from the old flat-PHP site (archived in
`oldwebsiteJuly2025.zip`), e.g. `packers-and-movers-in-indore.php` →
`indore-packers-movers-madhya-pradesh`. Implemented as a long `if/else if` chain on
`$this->uri->segment(1)`, with a final `$redirects` associative array. Also called explicitly by
`Packers_movers::state_services()` and `Packers_movers::city()`.

`models/home_mdl.php` — **dead file from an unrelated project** ("Niram Paint",
`niram@gmail.com`, `https://www.niram.com/`). Never loaded anywhere. Recorded so you know it is
baseline cruft, not something that went missing.

### 9.3 `about` — 12 static pages, all `layout2`

`index`→about · `choose`→why-choose-us · `certificate` · `branch` · `fraud` · `mission` ·
`faq` · `iba` · `privacy` · `disclaimer` · `terms` · `refund` · `payment`

Every method has the same 5-line shape. `iba()` was copy-pasted from `faq()` and still carries
the FAQ title and description. Views `infrastructure.php` and `homecertificate.php` exist;
`infrastructure` is routed but **has no controller method**.

### 9.4 `services` — 10 static pages

Methods present: `office`, `car`, `loading`, `household`, `domestic`, `localshifting`,
`warehouse`, `bike`, `international`, `packers_indore`.

Views present (14): the above plus `home_relocation.php`, `insurance.php`, `luggage.php`,
`service.php`.

`packers_indore()` calls `$this->load->database()` but never queries; hardcodes phone `9630553460`.

### 9.5 `packers_movers` — the SEO engine

| Method | Route | View |
|---|---|---|
| `index()` / `state()` | `/our-location` | `states` |
| `state_services($state)` | `/{state}`, `/packers-movers-(:any)-india` | `city_list` |
| `city($state,$city)` | `/(:any)-packers-movers-(:any)` | `view_service` |
| `from_to($from,$to)` | `/packers-movers-from-(:any)-to-(:any)` | `from_city_to_city` |
| `get_title($city,$state,$phone,$address)` | — | per-city SEO override table |

Slug normalisation used everywhere: `_`→space, `-`→space, `ucwords()`, plus `urldecode()` on city.

`get_title()` currently overrides **only Bhopal**; every other city falls through to a generic
template string.

#### Flat city data — `packers_movers/views/data/` (44 files)

Each defines `$cities`:

```php
//SELECT name as nm,latitude as lat,longitude as lon,state_code as sc FROM `cities` WHERE state_code='BR'
$cities = array(
        array('nm' => 'Patna', 'lat' => '25.41667000', 'lon' => '85.16667000', 'sc' => 'BR'),
        // array('nm' => 'Amarpur', 'lat' => '25.03967000', 'lon' => '86.90247000', 'sc' => 'BR'),
);
```

**Most rows are commented out — that is deliberate.** Commenting/uncommenting a line is how the
live city list is curated. If a city page disappears, check whether its line got re-commented.

`states.php` uses a different shape:
`array('name'=>…, "desc"=>…, "area"=>…, "near_states"=>…, "population"=>…)`.

`city_list.php` does `include "data/$st.php"` and loops `$cities`.

Files present include both `maharashtra.php` and `maharastra.php` (misspelled duplicate).

### 9.6 `slimcity` — 14 service × city generators

`home` · `iba` · `office` · `packingmoving` · `loadingunloading` · `bikeshifting` ·
`carshifting` · `warehousing` · `insurance` · `Courier` · `international` · `pet` ·
`domestic` · `single` · `local`

Each takes `($city, $state)`, normalises slugs, sets SEO strings, renders via `layout2`.
Several default `$state` to `"Chandigarh"`. `carshifting()` special-cases the misspelling
`coimbature` → 301 to `car-transportation-in-coimbatore`.

### 9.7 `contacts` — forms

| Method | Validation | Action |
|---|---|---|
| `index()` | — | renders contact page |
| `booking()` | name required; phone numeric, exactly 10 | insert `bookings` + email + external CRM POST |
| `contact()` | name, phone | insert `contacts` + email |
| `faq()` | name, phone | insert `faq` |
| `newsletter()` | email required | insert `newsletter` |

Responses are bare `"1"` / `"0"` or an HTML alert div — **not** JSON.

`Contacts_mdl::bookings()` also POSTs to `https://app.vpmaxpackersandmovers.com/contact/insert_enquiry`
via `call_app_api()`. The cURL response is captured but never inspected.

`models/Contacts_mdl1.php` is an unused near-duplicate. Views `form1.php`, `quoteform1.php`,
`quotemodal2.php` are duplicated variants.

### 9.8 `reviews`

| Method | Behaviour |
|---|---|
| `index()` | paginated list, 30/page, `?star=N` filter, base URL `customer-feedback`, `status=1` only |
| `view($id)` | single review; **increments `views` by +7 per load** |
| `review()` | AJAX submit → JSON `{err,msg}`; rejects duplicate email |
| `revw()` | dead — calls a model/method that does not exist |
| `emotions()` | dead — uses `$this->v_model`, never loaded |
| `image_upload()` | `assets/temp` → 700px main + 200px thumb → `assets/uploads/reviewimg/` |

### 9.9 `blog`

`index()` redirects to `view()`. `view()` paginates 6/page, `ORDER BY b_id DESC`.
`read($title='', $bid)` loads one post by `b_id`; `$title` is a decorative SEO slug.

### 9.10 `gallery`

`photo_gallery()` → `SELECT * FROM gallery WHERE album_name='gallery'`.
Route `/video-gallery` exists but `video_gallery()` **is not implemented**.

### 9.11 `places` — Google Places proxy

`autocomplete()` (POST `q`, minimum 3 chars) → `places.googleapis.com/v1/places:autocomplete`
`details()` (POST `id`) → `places.googleapis.com/v1/places/{id}?fields=formattedAddress,addressComponents`

Powers the "moving from / moving to" address fields on the quote form.

### 9.12 Admin panel

`App::index()` renders the shell; `App::app_main()` concatenates every module's `ctrl_*.js`;
`main.js` declares the AngularJS module `groveusCms` and ~25 ui-router states.

Every admin module implements the same four endpoints:

| Endpoint | Method | Behaviour |
|---|---|---|
| `index()` | GET | returns the module's HTML partial for Angular `templateUrl` |
| `view_data()` | GET | JSON list; optional `?<pk>=` filter, `?data=` column select |
| `save_data()` | POST | validate, then insert if no PK in POST else update |
| `delete_data()` | GET | `?id=` → unlink images, delete row |

Models are near-identical: `private $table` + `view_data / add_data / update_data / delete_data`.

| Module | Table | Notes |
|---|---|---|
| `login` | `admin_profile` | auth, change password |
| `app` | — | SPA shell, JS aggregation, help |
| `dashboard` | — | `fetch_cards_data()` counts bookings/gallery/contacts/blog/logs |
| `blog` | `blog` | CRUD + image upload (720px / 100px thumb) |
| `city` | `city` | content, phone, phone2, whatsapp, status, banner |
| `branches` | `branches` | branch directory |
| `contact` | `contacts` | enquiries; `booking.php` view reads `bookings` |
| `newsletter` | `newsletter` | subscribers |
| `reviews` | `reviews` | moderation |
| `gallery` | `gallery` | images grouped by `album_name` |
| `album` | `album` | albums |
| `offers` | `offers` | promotions |
| `logs` | `logs` | audit trail; `add_data($title,$object)` stores user/date/time |

**Authentication** (`admin/modules/login/models/Mdl_login.php`):

```php
$where = array("username" => $post['user'], "password" => md5($post['pass']));
$query = $this->db->where($where)->get('admin_profile');
// on match, session gets: name, username, user_id
```

Session gate used elsewhere: `if ($this->session->userdata('username'))`.

---

## 10. Business data hardcoded in PHP

These values live in code rather than the database, so they are easy to change and easy to lose.
Recorded verbatim.

### 10.1 Branch phone + address table — `Packers_movers::city()`, lines 71–140

Evaluated as an `if / elseif` chain **in this order**; first match wins.

| # | Match | Phone | Address |
|---|---|---|---|
| 1 | city = Indore | 9669453460 | Phase No.1, RH 517, Scheme No. 78, Pink City, Indore, Madhya Pradesh 452010 |
| 2 | state = Indore | 9669453460 | *(same as above)* |
| 3 | city = Bhopal | 9630153460 | Office No. 542, Rajadhani Paras City, Transport Nagar, Patel Nagar, Kokta, Bhopal, Madhya Pradesh 462022 |
| 4 | city = Sagar | 9669453460 | Ground floor, Shop 2, JL Institute of study center, Tilak Ganj, Ward 14, Sagar, Madhya Pradesh 470002 |
| 5 | city = Jabalpur | 9993603460 | 1355, Kanchan Vihar, Vijay Nagar, Jabalpur, Raksha, Madhya Pradesh 482002 |
| 6 | city = Damoh | 9630483460 | Shop No 22, Rd, near SBI Bank, Naka, Killai, Jabalpur, Madhya Pradesh 470661 |
| 7 | city = Katni | 9630483460 | Shop No 2, near SBI ATM, Jharra Tikuriya, Katni, Madhya Pradesh 483501 |
| 8 | state = Madhya Pradesh **and** city = Chhatarpur | 9993983460 | Office No 530, Suncity Colony, Ramji Nagar, Chhatarpur, Kanti, Madhya Pradesh 471001 |
| 9 | city = Gwalior | 9752383460 | Shop No.8, City Center, Jiwaji University, Mahalgaon, Gwalior, Madhya Pradesh 474011 |
| 10 | city = Bina | 9109083460 | Shop No.5, Malkhedi Railway Station Rd, Chitrakoot, Bina, Bina Railway Colony, Madhya Pradesh 470113 |
| 11 | city = Tikamgarh | 9993983460 | Shop No. 11, State Bank, Kile Ka Maidan, near Anand Lodge, Tikamgarh, Madhya Pradesh 472001 |
| 12 | city = Bahadurgarh | 9109063460 | 422, Shiv Chowk, near Shiv Mandir, Kailash Colony, Bahadurgarh, Haryana 124507 |
| 13 | city = Rewari | 9034921515 | Shop No.25, Ground Floor, New Balaji market, beside BMG Mall, New Colony, Rewari, Haryana 123401 |
| 14 | city = Manesar | 9109063460 | Shop No 52, opposite Bal Bharti School, Sector 1, Manesar, Gurugram, Haryana 122052 |
| 15 | city = Gurugram | 9870104515 | Plot No. 5, Gali Number 1, near CRPF Camp Chowk, Shiv Vihar, Sector 12, Gurugram, Haryana 122001 |
| 16 | city = Sector 53 | 9109063460 | Shop No.33, Golf Course Rd, near South Point Mall, Parsvnath Exotica, Sector 53, Gurugram, Haryana 122011 |
| 17 | state = Delhi **and** city = Chhatarpur | 9034951515 | Shop No 44, D-87, near Chattarpur Enclave, Chhatarpur Enclave Phase 2, Chattarpur Enclave, Chhatarpur, New Delhi, Delhi 110074 |
| 18 | state = Maharashtra | 9671113460 | Shop No 52, opposite Bal Bharti School, Sector 1, Manesar, Gurugram, Haryana 122052 |
| 19 | city = Chandigarh | 9630263460 | Plot No. -15, Sector-26 Transport Nagar, Chandigarh -160101 `<br>` Branch Head: Mr. Amit Kumar |
| 20 | city = Bangalore | 9379005001 | Sy.No.65/1 Heggadadevanapura Village, Dasanapura Hobli, Bangalore North Taluk - 562162 `<br>` Branch Head: Mr. Sandeep Kumar |
| 21 | city = Ghaziabad | 9810666641 | First floor, shop no-36, Orbit plaza, Crossings Republik, Ghaziabad, Uttar Pradesh 201016 `<br>` Branch Head: Mr. Pankaj Sir |
| 22 | city = Pune | 9671113460 | House No. 35, Niranjan Madhav Rd, Shaniwar Peth, Pune, Maharashtra 411030 |
| — | **fallback (else)** | 9669453460 | Phase No.1, RH 517, Scheme No. 78, Pink City, Indore, Madhya Pradesh 452010 |

`$phonehtml` is derived as `"tel:" . $phone`.

⚠️ Rows 8 and 17 both match **Chhatarpur** and are separated only by state. Row 18 (Maharashtra)
carries a **Haryana** address — recorded as-is; that is the baseline value.

### 10.2 Other hardcoded values

| Value | Location |
|---|---|
| Phone `9630553460` | `Services::packers_indore()` |
| Phone `9669453460` in Bhopal SEO description | `Packers_movers::get_title()` |
| Sitemap base URL `https://vpmaxpackersandmovers.com` | `Sitemap.php:106` |
| 48-entry metro list | `Sitemap::generate_sitemap_xml()` |
| 28-state file map | `Sitemap::imported_city_list()` |
| Notification recipient `vpmaxpackersandmovers@gmail.com` | `Contacts_mdl::bookings()`, `::contact()` |
| Sender `info@vpmaxpackersandmovers.com` | same |
| Indian state → 2-letter code map | `template/views/header.php` |

---

## 11. Database schema

⚠️ **There is no `.sql` dump in this project.** The table and column list below is inferred from
the queries the code actually runs, so it covers used columns only — not types, indexes,
defaults, or unused columns. **Export the live schema and keep the dump alongside this file.**

| Table | Key | Columns used in code |
|---|---|---|
| `admin_profile` | `id` | `name`, `username`, `password` (md5), `usertype` (present, unused) |
| `bookings` | — | `name`, `email`, `phone`, `mfcity`, `mtcity`, `msg` |
| `contacts` | — | `name`, `phone`, `email`, `message` |
| `faq` | — | `name`, `phone`, `question` |
| `newsletter` | — | `email` |
| `blog` | `b_id` | `title`, `description`, `author`, `date`, `time`, `tags`, `image` |
| `reviews` | `r_id` | `b_id`, `name`, `email`, `r_title`, `r_desc`, `r_img`, `stars`, `status`, `views` |
| `gallery` | — | `album_name`, image fields |
| `album` | — | album metadata |
| `city` | `c_id` | `state`, `city`, `title`, `content`, `phone`, `phone2`, `whatsapp`, `status`, `image` |
| `branches` | — | branch fields incl. `image` |
| `offers` | — | offer fields |
| `logs` | `auto_id` | `data`, `data_title`, `date`, `time`, `user` |
| `emotions` | `e_id` | `b_id`, `r_id`, `user_id`, `likes` — written only by dead code |

Primary keys are inconsistent across tables (`id`, `b_id`, `r_id`, `c_id`, `auto_id`), and dates
are stored as separate `date` / `time` string columns rather than DATETIME.

### Upload paths

| Module | Destination | Sizes |
|---|---|---|
| Blog (admin) | `assets/uploads/blog/` + `thumb/` | 720px, 100px |
| Reviews (public) | `assets/uploads/reviewimg/` + `thumb/` | 700px, 200px |
| Gallery (admin) | `assets/uploads/gallery/` | — |
| City (admin) | `./files/citybanner/` + `thumb/` | 720px, 100px |

All uploads stage through `assets/temp/`, which is emptied by `unlink()` after resizing.
Filenames are `mt_rand() . time()` or `time() . mt_rand()`.

⚠️ `city` writes to `./files/citybanner/` — a directory **outside `assets/` that does not exist
in this snapshot**. Recorded as baseline.

---

## 12. Credentials register

Passwords and keys are **deliberately not reproduced in this document**, so that the file can be
copied, shared, or committed without leaking them. What is recorded is exactly *where* each
secret lives, so you can tell whether one has been changed and restore it from your own secure
backup or your hosting control panel.

| Secret | Location | Fingerprint (first/last 2 chars) |
|---|---|---|
| MySQL password | `application/config/database.php` and `admin/config/database.php` | `0?` … `zn` (10 chars) |
| MySQL user | both `database.php` | `u743086279_vpmaxuser` |
| SMTP password | `application/modules/contacts/models/Contacts_mdl.php:15` | `tW` … `G8` (12 chars) |
| SMTP host / user | same file, lines 12–14 | `smtp.hostinger.com`, `info@vpmaxpackersandmovers.com`, port 587 |
| Google Places API key | `application/modules/places/controllers/Places.php:6` | `AI` … `Qu` (39 chars) |
| Admin `encryption_key` | `admin/config/config.php` | `er` … `$` (40 chars) |
| Public `encryption_key` | `application/config/config.php` | **empty string** |
| CRM endpoint (no auth token) | `Contacts_mdl::bookings()` | `https://app.vpmaxpackersandmovers.com/contact/insert_enquiry` |

Store the real values in a password manager. If you want them written into a local-only copy of
this document, that can be added — just keep that copy out of any repository or shared folder.

---

## 13. Known issues **present at baseline**

Everything in this section already exists in the snapshot. It is recorded so that later you can
tell a pre-existing quirk apart from something newly broken — **do not "restore" these thinking
they are regressions.**

### Security posture at baseline

| ID | Severity | Issue |
|---|---|---|
| S1 | Critical | 11 of 15 admin controllers have **no session check**: `album`, `blog`, `branches`, `city`, `contact`, `dashboard`, `gallery`, `newsletter`, `offers`, and (at baseline) `ship_main`, `ship_tracking`. Their `view_data` / `save_data` / `delete_data` endpoints are reachable without logging in — unauthenticated read of customer PII plus write, delete and file upload. The two `ship_*` modules have since been deleted; the remaining 9 are still unguarded. |
| S2 | Critical | Admin passwords hashed with **unsalted MD5** (`Mdl_login.php:11` and `:37`). |
| S3 | Critical | Production DB credentials committed in both `database.php` files. |
| S4 | Critical | SMTP password committed in `Contacts_mdl.php:15`. |
| S5 | Critical | Google Places API key committed in `Places.php:6`, behind a public unthrottled proxy. |
| S6 | High | `csrf_protection = FALSE` in **both** apps; `encryption_key` empty in `application/`. |
| S7 | High | `/generate-sitemap` requires no authentication and writes a file to disk. |
| S8 | High | `$_GET['data']` flows into `$this->db->select()` in every admin `view_data()`. |
| S9 | Medium | `Login::test()` prints the entire `$_SESSION` to any caller. |
| S10 | Medium | No rate limiting on any public form endpoint. |

### Functional bugs

| ID | Issue |
|---|---|
| K1 | 13 `comp[…]` keys are commented out in `MX/Controller.php` but still used by views. `$mail` appears in 11 files and `$mailhtml` in 6, so the footer and top navigation render a **blank email link on every page**, and `header.php:100` emits `"email": ""` inside the JSON-LD schema. |
| K2 | `contacts/views/contacts.php:95` has `$mail` and `$mailhtml` **swapped** (`href` gets the address, the link text gets the `mailto:`). |
| K3 | Four routes point at `Services` methods that do not exist: `/home-relocation`→`homeRelocation`, `/courier-and-cargo`→`courier`, `/luggage-delivery`→`luggage`, `/goods-insurance`→`insurance`. Views exist for three of them. **These are linked from `services/views/service.php` and `slimcity/views/city_links.php`, so those links 404 today.** |
| K4 | `infrastructure` is routed to `about/infrastructure`; no such method (the view exists). |
| K5 | `/video-gallery` is routed; `Gallery::video_gallery()` is not implemented. |
| K6 | `Packers_movers::city()` lines 159–162: the `keywords` value is malformed — three strings become positional array elements instead of continuing the value, so most keywords are dropped. |
| K7 | `Sitemap::imported_city_list()` maps `'jharkhand' => 'andhra-pradesh'`, giving Jharkhand cities Andhra Pradesh URLs. |
| K8 | `Sitemap` `$static_pages` lists URLs with no matching route (`privacy-policy`, `fraud-detect`, `home-shifting`, `automobile-relocation`, `warehousing`, `reviews`, `international`). |
| K9 | `Blog::read($title='', $bid)` — required parameter after an optional one; deprecated in PHP 8.0+. |
| K10 | `City::save_data()` line 25 uses the literal placeholder `is_unique[table_name.city]`; overridden later by the correct rule at line 35. |
| K11 | `City::delete_data()` queries the **`branches`** table to find a city's image. |
| K12 | `Blog::delete_data()` and `City::delete_data()` call `unlink()` on variables that are undefined when no row matches. |
| K13 | `Login::logout()` calls `set_userdata('')` with a string; works only because `sess_destroy()` follows. |
| K14 | `About::iba()` still carries the FAQ title and description. |
| K15 | `.htaccess` uses `%{HTTPS_HOST}`, which is not a real Apache variable (see §7). |
| K16 | `Reviews::view()` increments `views` by **+7** per page load — appears intentional. |
| K17 | Branding is inconsistent: `company3` = "Shivam Packers and Movers" / shivammoverspackers.com, address in Bhagalpur **Bihar**, but `addressRegion` = "Sagar" (a Madhya Pradesh city), while `base_url`, `.htaccess` and most controller strings say "VP Max Packers and Movers" / vpmaxpackersandmovers.com. |

### Dead code present at baseline

- `application/modules/home/models/home_mdl.php` — belongs to an unrelated "Niram Paint" project
- `Reviews::revw()` and `Reviews::emotions()`; the `emotions` table is written only by these
- `application/modules/contacts/models/Contacts_mdl1.php`
- `Template::layout3()` — defined, never called
- Duplicate views: `home1.php`, `city_content1.php`, `form1.php`, `quoteform1.php`,
  `quotemodal2.php`, `slider1.php`, `coinflip.php`, `icons_img.php`,
  `data/maharastra.php` (misspelled twin of `maharashtra.php`)
- ~12 AngularJS ui-router states with no controller: `informations`, `organisation`, `slider`,
  `sub_menu`, `users`, `video`, `team`, `page`, `change_logo`, `admin_profile`, `change_logo`
- `oldwebsiteJuly2025.zip` — 17 MB archive, not served

---

## 14. Change log

Add a row every time you intentionally change something, then re-baseline (§2.4).

> **The project is now under Git** (`git init`, 2026-08-13). Git records the actual previous
> contents, which the hash manifest cannot. Use `git log` / `git diff` in preference to §2.1;
> the manifest is no longer regenerated after every change.
>
> - `1a4e42e` — Baseline: VP Max site as received
> - `4771c0f` — Design: Sewika brand shell + homepage

| Date | File(s) | What changed | Original value | Changed by |
|---|---|---|---|---|
| 2026-08-12 | — | Baseline snapshot created | — | — |
| 2026-08-13 | `.git/`, `.gitignore` | Project placed under version control | not tracked | Claude |
| 2026-08-13 | `third_party/MX/Controller.php` | Company details replaced with Sewika **placeholder** data; the 13 commented-out keys uncommented, which fixes issue **K1** (blank email link sitewide). **Values only — no logic changed.** | See §5 | Claude |
| 2026-08-13 | `assets/css/sewika.css` | **New.** Design system: tokens, Bootstrap variable bridge, components | did not exist | Claude |
| 2026-08-13 | `assets/js/sewika.js` | **New.** Sticky header, counters, scroll reveal, quote-form submit, address autocomplete | did not exist | Claude |
| 2026-08-13 | `assets/images/brand/*` | **New.** Logo, icon, OG image generated from the supplied artwork | did not exist | Claude |
| 2026-08-13 | `template/views/header.php` | Rewritten. Meta + JSON-LD preserved; asset loading cleaned; canonical URL now protocol-aware; **VP Max Google Ads tracking removed** | see git | Claude |
| 2026-08-13 | `template/views/navigation.php` | Rewritten as a Bootstrap navbar. VP Max's hardcoded social links removed. **Location/city menu item removed** | see git | Claude |
| 2026-08-13 | `template/views/slider.php` | Rewritten as the split hero with an inline quote form | see git | Claude |
| 2026-08-13 | `template/views/footer.php` | Rewritten. **Meta Pixel removed**; city-links column removed; AOS init and three inline scripts removed | see git | Claude |
| 2026-08-13 | `template/views/call_widget.php` | Four overlapping floating widget systems replaced with one stack; hardcoded phone numbers now come from the branding block | see git | Claude |
| 2026-08-13 | `home/views/home.php` | Rewritten: trust strip, process, services, why-us, stats, reviews, FAQ | see git | Claude |
| 2026-08-13 | `contacts/views/quotemodal.php` | Restyled; inline `<style>` moved to `sewika.css`; JS moved to `sewika.js`; **removed the `gtag_report_conversion()` call**, which would have thrown a ReferenceError once the tracking was deleted. **Form field names unchanged.** | see git | Claude |
| 2026-08-13 | `home/controllers/Home.php` | Page `title` / `description` **string literals only** for `index()` and `search()`. No logic changed. | "VP Max Packers and Movers Indore …" | Claude |
| 2026-08-13 | **Deleted** | `assets/css/bootstrap.min.css`, `assets/css/all.min.css` (both superseded by CDN, referenced nowhere), `assets/js/jquery.min.js` (unreferenced), `home/views/home1.php`, `template/views/slider1.php` (dead duplicates) | see git | Claude |
| 2026-08-13 | `.htaccess`, `application/config/config.php` | **LOCAL DEV.** Production host redirects commented out, `RewriteBase /courier/`, `base_url` → `http://localhost/courier/`. **Must be reverted before deploying.** | See §7, §4.1 | Claude |
| 2026-08-16 | **Shipment tracking removed** | Public `/track-shipment` page, `About::tracking()`, `Contacts::tracking()` + model query, the "Track" nav item and track FAB, `.sw-fab-track`; admin `ship_main` and `ship_tracking` modules with their router states, JS registration, sidebar "Operations" group, dashboard card and quick action; `ship_main` / `ship_tracking` dropped from the schema and demo seed. Tables are **not** dropped automatically — see the note in `db/sewikapm-schema.sql`. | see git | Claude |
| 2026-08-25 | `deploy-config.php`, `deploy-config.example.php` | **New.** Single source for base URL, DB credentials, SMTP and the sitemap token. Picks local-vs-live from the request hostname (or a `SEWIKA_ENV` env var), so the same files run on XAMPP and on GoDaddy with nothing to toggle. The real file is git-ignored; only the template is tracked. | did not exist | Claude |
| 2026-08-25 | `application/config/config.php`, `admin/config/config.php` | `base_url` now `SEWIKA_BASE_URL`. `index_page` → `''` (clean URLs, matching the canonical tag and sitemap). Encryption keys set — the public one was **empty**, the admin one a keyboard-mash literal, and they are now distinct. `log_threshold` → `1`. `cookie_secure` follows the connection; `cookie_httponly` on. Admin `sess_cookie_name` → `sewika_admin_session`; it was `ci_session` in **both** apps, so on one domain each destroyed the other's session. | See §4.1 | Claude |
| 2026-08-25 | `application/config/database.php`, `admin/config/database.php` | Credentials now come from `deploy-config.php`. `db_debug` and `save_queries` keyed to environment rather than to `ENVIRONMENT`, which was always `production`. | `root` / blank password | Claude |
| 2026-08-25 | `.htaccess` | Rewritten. `RewriteBase /courier/` removed entirely — relative substitution resolves correctly at root and in a subfolder. HTTPS + non-www redirects now **live**, skipped for localhost by condition instead of being commented out, and proxy-aware so GoDaddy's SSL termination cannot cause a redirect loop. Front controller gained `QSA`; without it the `?` substitution discarded the incoming query string, so `/search?q=…` reached PHP with an empty `$_GET`. Added deny rules for `deploy-config.php`, `.sql`/`.md`/`.zip`/dotfiles, `/db`, `/.git`; security headers; `X-Robots-Tag: noindex` on the admin panel; asset caching. | See §7 | Claude |
| 2026-08-25 | `index.php`, `admin-area-panel.php` | `ENVIRONMENT` derived from `deploy-config.php` instead of defaulting to `production` everywhere. Local work now shows real errors rather than blank pages; live is unchanged. | always `production` | Claude |
| 2026-08-25 | `application/views/errors/html/error_db.php` | **New.** Was missing while `cli/error_db.php` existed, so a database outage made `Exceptions.php` fail to include its own error page — a blank white page with no clue. Shows a plain apology in production and a pointer to the `SEWIKA_DB_*` values otherwise. | did not exist | Claude |
| 2026-08-25 | `home/controllers/Home.php` | `error()` now sends `set_status_header(404)`. It returned **HTTP 200** with an error page — a soft 404, which Google indexes as real content. Title changed from "Error" to a branded one. | see git | Claude |
| 2026-08-25 | `template/controllers/Sitemap.php` | Static page list corrected: `home-shifting`, `privacy-policy`, `fraud-detect`, `car-transportation`, `international`, `automobile-relocation`, `warehousing` and `blog/view` were **not routes** and were being submitted to Google as 404s. Replaced with 29 verified slugs. `write_file()` now requires `SEWIKA_SITEMAP_TOKEN` over HTTP — it was an open endpoint that wrote a 400 KB file on demand. | see git | Claude |
| 2026-08-25 | `robots.txt`, `sitemap.xml` | **New**, replacing `robots1.txt` / `sitemap1.xml`, which crawlers never fetch under those names and which still listed **1,872 URLs on `vpmaxpackersandmovers.com`**. Regenerated: 2,044 URLs on the correct domain. Legacy `.php` URLs deliberately left crawlable so their 301s can pass ranking on. | see git | Claude |
| 2026-08-25 | `contacts/models/Contacts_mdl.php` | SMTP settings read from `deploy-config.php`; added `smtp_crypto` and a 10 s timeout so a stalled handshake cannot hold a page load open. | `smtp.example.com` / `CHANGE_ME` | Claude |
| 2026-08-25 | **Deleted** | `contacts/models/Contacts_mdl1.php` — dead code containing a **working Hostinger SMTP password in plain text**; the credential is still in git history and must be rotated. `home/models/home_mdl.php` — dead code that emailed customers "Thanks for requesting a Quotation from **Niram Paint**". | see git | Claude |
| 2026-08-25 | `assets/uploads/.htaccess` | **New.** Strips PHP handlers and denies script extensions in the visitor-upload directory, so a bypassed upload filter yields inert data rather than code execution. | did not exist | Claude |
| 2026-08-25 | `system/libraries/Profiler.php` | Pre-PHP-8 `$this->_compile_{$section}` dynamic-property syntax replaced with `$this->{'_compile_'.$section}`. The file **would not compile on PHP 8 at all**; nothing loads it today, but enabling the profiler to debug a live issue would have killed the site. Matches the upstream 3.1.9 fix. | see git | Claude |
| 2026-08-25 | `DEPLOYMENT.md` | **New.** GoDaddy runbook: cPanel database and mailbox setup, what not to upload, permissions, SSL ordering, a verification table, and the outstanding content issues. | did not exist | Claude |
| 2026-08-25 | `third_party/MX/Controller.php` | **Real contact details.** All 24 placeholder phone values (head office, WhatsApp, and 19 branches) replaced with `7008699139`; all 9 role addresses (`info`/`sales`/`support`/`enquiries`/`cancellations`/`replyTo`/`mailfrom`) replaced with `d44911315@gmail.com`. Verified rendering in visible text, `tel:` / `wa.me` / `mailto:` links and the JSON-LD `telephone` / `email`. **Note:** `mailfrom` as a gmail.com address fails SPF/DMARC when sent from GoDaddy — documented inline and in `DEPLOYMENT.md`. Addresses, contact-person names and the branch list remain placeholder. | `9000000000`–`9000000018`, `*@sewikapackers.com` | Claude |
| 2026-12-05 | `template/controllers/Sitemap.php`, `template/views/locations_list.php`, `template/views/location.php`, `config/routes.php`, `deploy-config.example.php` | **Sitemap is now live.** `/sitemap.xml` is built per request (same approach as the sraj site) from the page list, the `/our-location` state list — moved into `locations_list.php` so the page and the sitemap share it — the uncommented cities of those states, and the blog table. `/generate-sitemap`, its token and the static `sitemap.xml` are gone. Also removed a blank line before `<?php` in `routes.php` that prefixed every response with a newline and made the XML invalid. | static file written by token-protected `/generate-sitemap`, `lastmod` = date of generation | Claude |

---

## 15. Local development notes

This working copy **will not run as-is**:

1. Apache and MySQL were not running at snapshot time (nothing listening on `:80` or `:3306`).
2. `base_url` is the production domain, so generated links point at the live site.
3. `.htaccess` **force-redirects any non-`vpmaxpackersandmovers.com` host to production** —
   opening `localhost/courier` bounces you to the live site.
4. There is no SQL dump, so the database must be imported from the live server.

To run locally: start XAMPP; comment out the two redirect blocks in `.htaccess`; set
`base_url` to `http://localhost/courier/`; set `RewriteBase /courier/`; point both
`database.php` files at a local DB; import the schema.

**Remember to revert steps 2 and 3 before deploying** — and re-run §2.1, which will flag both
files as changed.
