<?php
/**
 * TEMPLATE. Copy this file to deploy-config.php and fill in the values.
 *
 *     cp deploy-config.example.php deploy-config.php
 *
 * deploy-config.php is git-ignored because it holds the live database and
 * mailbox passwords. This template is committed so a fresh checkout knows
 * what needs filling in.
 *
 * It is the ONLY file you edit when moving between localhost and GoDaddy.
 *
 * Both CodeIgniter applications (the public site in application/ and the
 * admin panel in admin/) require this file from their config.php and
 * database.php, so the base URL and database credentials are defined once
 * instead of in four places.
 *
 * The environment is decided by the hostname the request arrived on, so the
 * same set of files runs unmodified in both places — there is nothing to
 * toggle by hand before an upload.
 *
 * DO NOT print anything from this file. It is included before CodeIgniter
 * sends headers; a stray newline outside the PHP tags breaks the session.
 */

if (defined('SEWIKA_ENV')) {
    return; // already loaded by the sibling application
}

/* ---------------------------------------------------------------------------
 | 1. Which machine are we on?
 |
 | Anything not in this list is treated as the live site. Erring towards
 | "live" is deliberate: a misdetected production server would otherwise try
 | to connect to MySQL as root with no password and expose debug output.
 * ------------------------------------------------------------------------ */
$sewikaHost = isset($_SERVER['HTTP_HOST'])
    ? strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'])) // strip :8080 etc.
    : 'cli';

$sewikaLocalHosts = array('localhost', '127.0.0.1', '::1', 'sewika.test', 'sewika.local');

// An explicit environment variable wins over hostname detection. This is what
// makes CLI work usable: a command line has no HTTP_HOST, so it would otherwise
// fall through to "live" and try to reach the production database. Regenerate
// the sitemap on this machine with:
//
//     SEWIKA_ENV=local php index.php template/sitemap/write_file
//
$sewikaForced = getenv('SEWIKA_ENV');

define('SEWIKA_ENV', in_array($sewikaForced, array('local', 'live'), TRUE)
    ? $sewikaForced
    : (in_array($sewikaHost, $sewikaLocalHosts, TRUE) ? 'local' : 'live'));
define('SEWIKA_IS_LIVE', SEWIKA_ENV === 'live');

/* ---------------------------------------------------------------------------
 | 2. Canonical domain
 * ------------------------------------------------------------------------ */
define('SEWIKA_DOMAIN', 'sewikapackers.com');

/* ---------------------------------------------------------------------------
 | 3. Base URL
 |
 | Built from the request rather than hard-coded, so the app works whether it
 | sits at the domain root (GoDaddy public_html) or in a subfolder
 | (http://localhost/sewikapackersmovers/). SCRIPT_NAME gives us the folder
 | the front controller actually runs from.
 |
 | On the live site the host is pinned to the canonical domain instead of
 | echoing HTTP_HOST back, so a forged Host header cannot rewrite every link
 | on the page to an attacker's domain.
 * ------------------------------------------------------------------------ */
$sewikaScheme = (
    (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
    // GoDaddy terminates SSL at a proxy, so $_SERVER['HTTPS'] can be unset
    // on a request the visitor made over https. Trust the forwarded header.
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
) ? 'https' : 'http';

if (SEWIKA_IS_LIVE) {
    define('SEWIKA_BASE_URL', 'https://' . SEWIKA_DOMAIN . '/');
} else {
    $sewikaDir = isset($_SERVER['SCRIPT_NAME'])
        ? str_replace(DIRECTORY_SEPARATOR, '/', dirname($_SERVER['SCRIPT_NAME']))
        : '/';
    $sewikaDir = ($sewikaDir === '/' || $sewikaDir === '.' || $sewikaDir === '')
        ? '/'
        : rtrim($sewikaDir, '/') . '/';

    define('SEWIKA_BASE_URL', $sewikaScheme . '://' . ($sewikaHost === 'cli' ? 'localhost' : $_SERVER['HTTP_HOST']) . $sewikaDir);
}

/* Only mark cookies "secure" when the connection really is HTTPS — flagging
   them secure over plain http on localhost would stop sessions working. */
define('SEWIKA_IS_HTTPS', $sewikaScheme === 'https');

/* ---------------------------------------------------------------------------
 | 4. Database credentials
 |
 | >>> BEFORE GOING LIVE: fill in the three GoDaddy values below.
 |
 | In cPanel: Databases -> MySQL Databases. Create the database and a user,
 | then "Add User To Database" and grant ALL PRIVILEGES. GoDaddy prefixes both
 | names with your cPanel account, so they will look something like
 | "sewika_live" and "sewika_admin" — copy them exactly as cPanel shows them.
 |
 | Leave the hostname as 'localhost': on cPanel the database server runs on
 | the same machine as PHP.
 * ------------------------------------------------------------------------ */
if (SEWIKA_IS_LIVE) {
    define('SEWIKA_DB_HOST', 'localhost');
    define('SEWIKA_DB_NAME', 'CHANGE_ME_db_name');
    define('SEWIKA_DB_USER', 'CHANGE_ME_db_user');
    define('SEWIKA_DB_PASS', 'CHANGE_ME_db_password');
} else {
    define('SEWIKA_DB_HOST', 'localhost');
    define('SEWIKA_DB_NAME', 'sewikapm');
    define('SEWIKA_DB_USER', 'root');
    define('SEWIKA_DB_PASS', '');
}

/* ---------------------------------------------------------------------------
 | 5. Outgoing mail (enquiry and booking notifications)
 |
 | These are TRANSPORT credentials — the mailbox the site authenticates as in
 | order to hand a message to a mail server. They are a separate thing from
 | the contact address shown on the site, which lives in the company block in
 | application/third_party/MX/Controller.php.
 |
 | Enquiries are DELIVERED to d44911315@gmail.com either way.
 |
 | >>> BEFORE GOING LIVE: create the mailbox in cPanel (Email -> Email
 | Accounts) and put its password in SEWIKA_SMTP_PASS.
 |
 | Why a mailbox on the domain and not Gmail directly:
 |
 |   - GoDaddy shared hosting blocks outbound connections to third-party SMTP
 |     servers, so smtp.gmail.com will simply fail to connect.
 |   - Mail sent from the hosting account with a gmail.com From: address
 |     fails SPF and DMARC, because GoDaddy is not authorised to send for
 |     gmail.com. That is a spam-folder result.
 |
 | Sending as info@sewikapackers.com through the local server passes both
 | checks, and the notification still arrives in the Gmail inbox.
 * ------------------------------------------------------------------------ */
define('SEWIKA_SMTP_HOST', 'localhost');
define('SEWIKA_SMTP_PORT', 587);
define('SEWIKA_SMTP_USER', 'info@' . SEWIKA_DOMAIN);
define('SEWIKA_SMTP_PASS', 'CHANGE_ME_mailbox_password');

/* ---------------------------------------------------------------------------
 | 6. Sitemap regeneration token
 |
 | /generate-sitemap writes sitemap.xml to disk. Left open, any visitor could
 | trigger that write repeatedly. The route now requires this token:
 |
 |     https://sewikapackers.com/generate-sitemap?key=YOUR_TOKEN
 |
 | Running it from the command line needs no token.
 * ------------------------------------------------------------------------ */
// Generate your own:  php -r "echo bin2hex(random_bytes(12));"
define('SEWIKA_SITEMAP_TOKEN', 'CHANGE_ME_generate_a_random_token');
