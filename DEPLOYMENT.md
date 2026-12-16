# Deploying to GoDaddy

Target: **sewikapackers.com**, GoDaddy Linux/cPanel hosting, site at the domain
root (`public_html`).

The codebase now detects local-vs-live from the hostname, so the same files run
on XAMPP and on the server. There is nothing to comment in or out before an
upload. The one file you fill in is `deploy-config.php`.

---

## 1. Before you upload

### Create the database

cPanel → **Databases → MySQL Databases**

1. Create a database. cPanel prefixes it with your account name, so you will end
   up with something like `sewika_live`.
2. Create a user, e.g. `sewika_app`. Use a generated password.
3. **Add User To Database** → grant **ALL PRIVILEGES**. This step is easy to skip
   and produces a "connection refused" that looks like a wrong password.

Import the schema in **phpMyAdmin → your database → Import**:

- `db/sewikapm-schema.sql` — tables (required)
- `db/seed-demo.sql` — demo content (optional; skip if you are entering real
  content through the admin panel)

### Create the mailbox

cPanel → **Email → Email Accounts** → create `info@sewikapackers.com`.

This is the mailbox the site *authenticates as* to send mail. It is not the
contact address — enquiries are delivered to `d44911315@gmail.com`, which is
what appears on the site.

Two reasons it has to be a mailbox on this domain rather than the Gmail account
directly:

- GoDaddy shared hosting blocks outbound SMTP to third-party providers, so
  `smtp.gmail.com` will not connect at all.
- Mail sent from the hosting account carrying a `gmail.com` From: address fails
  SPF and DMARC, because GoDaddy is not authorised to send for gmail.com.

### Fill in `deploy-config.php`

```
cp deploy-config.example.php deploy-config.php
```

Then set, in the `SEWIKA_IS_LIVE` branch:

| Constant | Value |
|---|---|
| `SEWIKA_DB_NAME` | the prefixed database name from cPanel |
| `SEWIKA_DB_USER` | the prefixed user name from cPanel |
| `SEWIKA_DB_PASS` | that user's password |
| `SEWIKA_SMTP_PASS` | the mailbox password |

Leave `SEWIKA_DB_HOST` as `localhost` — on cPanel, MySQL runs on the same
machine as PHP.

This file is git-ignored because it holds live passwords. Only the template is
tracked.

### Set the PHP version

cPanel → **MultiPHP Manager** → set the domain to **PHP 8.0**.

This matters. The site runs CodeIgniter **3.1.4**, which predates official PHP 8
support.

Every PHP file in the project now parses cleanly on 8.3 — one file,
`system/libraries/Profiler.php`, did not, and was fixed (see below). But parsing
clean is not the same as running clean: CI 3.1.4 has runtime behaviour that
later PHP versions changed, and the site has only been exercised end to end
against the PHP 8.0 that XAMPP serves. Match that, and treat a move to 8.2/8.3
as its own testing exercise.

GoDaddy commonly defaults new accounts to the newest PHP available, so this is
worth checking rather than assuming.

---

## 2. Upload

Upload the contents of this folder to `public_html/`.

**Exclude these** — roughly 70 MB of material that either does not belong on a
public server or actively leaks information:

| Exclude | Why |
|---|---|
| `.git/` | 52 MB. Contains the full source history, including a SMTP password that was committed before it was removed. |
| `oldwebsiteJuly2025.zip` | 18 MB archive of the previous site. |
| `baseline-manifest.sha256` | File inventory. |
| `DOCUMENTATION.md`, `REDESIGN-PLAN.md`, `DEPLOYMENT.md` | Internal notes. |
| `db/` | SQL schema — import it via phpMyAdmin instead. |
| `.DS_Store`, `Thumbs.db` | OS clutter. |

`.htaccess` blocks all of the above over HTTP as a second line of defence, but
the rules only apply on Apache. Do not rely on them — just don't upload the
files.

That leaves about 34 MB.

### Permissions

Directories `755`, files `644`. These four must be writable by the web server:

```
application/logs/     application/cache/
admin/logs/           admin/cache/
assets/uploads/       assets/temp/
```

If `assets/uploads/` is not writable, blog and gallery image uploads fail
silently in the admin panel.

---

## 3. Turn on HTTPS

cPanel → **SSL/TLS Status** → run **AutoSSL** for the domain.

`.htaccess` already forces HTTPS and collapses `www` to the bare domain, but
those redirects only make sense once a certificate exists. **Install the
certificate before pointing DNS at the server**, or the first visitors get a
browser security warning on a site that is also redirecting them to the URL
that triggers it.

Once HTTPS has been stable for a few days, you can uncomment the HSTS line in
`.htaccess`. Leave `preload` off — it is very hard to reverse.

---

## 4. Verify

Work through these in a fresh Incognito window. Regular windows cache
aggressively and will show you stale results.

| Check | Expected |
|---|---|
| `http://sewikapackers.com` | 301 → `https://sewikapackers.com` |
| `https://www.sewikapackers.com` | 301 → `https://sewikapackers.com` |
| Homepage | Loads, padlock shown |
| `/about`, `/office-shifting`, `/contacts` | Load — these prove the rewrite works |
| `/mumbai-packers-movers-maharashtra` | Loads — proves the city routes work |
| `/some-nonsense-url` | Error page, and **404** in DevTools → Network |
| `/deploy-config.php` | 403 or 404, never a blank page or a download |
| `/db/sewikapm-schema.sql` | 403 |
| Submit the contact form | Row appears in the DB, email arrives |
| Log in to `/admin-area-panel.php` | Admin panel loads |

If every page except the homepage 404s, `mod_rewrite` is not picking up
`.htaccess` — check that the hosting is Linux/cPanel and not Windows/Plesk.

If you get a blank white page, read `application/logs/` — that is why
`log_threshold` is now set to `1`.

---

## 5. After go-live

The sitemap needs no step. `https://sewikapackers.com/sitemap.xml` is built on
every request from the page list in `template/controllers/Sitemap.php`, the
states in `template/views/locations_list.php` and their cities in
`packers_movers/views/data/{state}.php`, plus the blog table. Uncomment a
state or a city and it is in the sitemap on the next request. `robots.txt`
already points at it.

Do **not** upload a `sitemap.xml` file to the web root: Apache would serve
the file instead of the live one, and it would go stale.

Submit `https://sewikapackers.com/sitemap.xml` once in Google Search Console.

---

## Still outstanding

These are content and code issues, not hosting configuration. The site will go
live without them, but they are visible to customers.

### Placeholder addresses and branch details

The phone number (`7008699139`) and email (`d44911315@gmail.com`) are now real
and live throughout — visible text, `tel:` / `wa.me` / `mailto:` links, and the
JSON-LD structured data Google reads.

Still fake in `application/third_party/MX/Controller.php`:

- **Postal addresses** — "Plot 14, Transport Nagar, Ring Road, Kolkata…" and the
  18 branch addresses.
- **Contact-person names** — "Mr. Arindam Bose", "Mr. Rakesh Malhotra", etc.
- **The branch list itself** — 19 cities, all currently sharing the one phone
  number. Delete the branches that do not exist.

The address feeds the `PostalAddress` in the structured data, so a fake one is
telling Google the business is somewhere it is not. That file is the single
source; no view hard-codes any of it.

### Enquiry mail may land in spam

`mailfrom` is set to the Gmail address, so enquiry notifications are *sent from*
`d44911315@gmail.com`. GoDaddy is not authorised to send on behalf of gmail.com,
so those messages fail SPF and DMARC.

Delivery to the Gmail inbox is unaffected — it is only the `From:` line that is
a problem. If enquiries start going missing, create `info@sewikapackers.com` as
a cPanel mailbox and set `mailfrom` to it. Nothing else changes.

### Four service pages are linked but do not exist

`application/modules/services/views/service.php` links to routes whose
controller methods were never written, so each is a 404 from the services page:

- `home-relocation` → `Services::homeRelocation()`
- `courier-and-cargo` → `Services::courier()`
- `luggage-delivery` → `Services::luggage()`
- `goods-insurance` → `Services::insurance()`

The homepage also links to `video-gallery` → `Gallery::video_gallery()`, and
`infrastructure` → `About::infrastructure()` is routed but missing.

Either write the pages or remove the links. They are excluded from
`sitemap.xml` already, so Google will not be told about them, but a visitor
clicking through from the services page will hit an error.

### Rotate the leaked SMTP password

`application/modules/contacts/models/Contacts_mdl1.php` was dead code carrying a
working Hostinger mailbox password in plain text. The file has been deleted, but
**the password is still in git history** and must be considered compromised.
Change it on the Hostinger account.

### CodeIgniter 3.1.4 is from 2017

Several security fixes have landed in the 3.1.x line since. Upgrading to 3.1.13
is a drop-in replacement of `system/` in most cases and is worth scheduling once
the site is stable.

Note that `system/libraries/Profiler.php` has been **modified** — it used the
pre-PHP-8 `$this->_compile_{$section}` dynamic-property syntax, which PHP 8
removed, so the file would not compile at all. Nothing loads it today (the
profiler is never enabled), but the moment anyone turned it on to debug a live
problem the site would have died with a parse error. It now uses
`$this->{'_compile_'.$section}`, which is what CodeIgniter itself shipped in
3.1.9. Upgrading `system/` wholesale will replace this file and carry the same
fix, so the change does not need preserving.
