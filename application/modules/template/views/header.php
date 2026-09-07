<?php
/**
 * Document head — shared by every public page.
 *
 * The variables used below ($company3, $phone, $mail, …) come from the
 * company details block in application/third_party/MX/Controller.php, which
 * Template::layoutN() merges into the view data. Change a company detail
 * there, not here.
 *
 * Page-level values ($title, $description, $module, $view_file) are set by
 * the controller that rendered this page.
 */

// Fall back to a generic description when the controller did not supply one.
if (empty($description)) {
    $description = "$company3 provides safe, on-time household, office and vehicle "
        . "relocation across India with professional packing and insured transit.";
}

// geo meta needs a city and state; use the company's own when the page has none.
if (empty($city))  $city  = $addressRegion;
if (empty($state)) $state = $companystate;

// Open Graph image — pages may override with their own.
if (empty($img)) $img = base_url('assets/images/brand/sewika-og.jpg');

// Canonical URL. Follows the current protocol so it stays valid on localhost
// as well as on the live HTTPS site.
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$url = $scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$url = ($url == site_url('home')) ? site_url() : strtolower($url);

// Two-letter state codes for the geo.region meta tag.
$stateCodes = [
    'Andhra Pradesh' => 'AP', 'Arunachal Pradesh' => 'AR', 'Assam' => 'AS', 'Bihar' => 'BR',
    'Chhattisgarh' => 'CG', 'Goa' => 'GA', 'Gujarat' => 'GJ', 'Haryana' => 'HR',
    'Himachal Pradesh' => 'HP', 'Jharkhand' => 'JH', 'Karnataka' => 'KA', 'Kerala' => 'KL',
    'Madhya Pradesh' => 'MP', 'Maharashtra' => 'MH', 'Manipur' => 'MN', 'Meghalaya' => 'ML',
    'Mizoram' => 'MZ', 'Nagaland' => 'NL', 'Odisha' => 'OR', 'Punjab' => 'PB',
    'Rajasthan' => 'RJ', 'Sikkim' => 'SK', 'Tamil Nadu' => 'TN', 'Telangana' => 'TG',
    'Tripura' => 'TR', 'Uttar Pradesh' => 'UP', 'Uttarakhand' => 'UK', 'West Bengal' => 'WB',
    'Delhi' => 'DL', 'Jammu and Kashmir' => 'JK', 'Ladakh' => 'LA', 'Puducherry' => 'PY',
    'Chandigarh' => 'CH', 'Andaman and Nicobar Islands' => 'AN', 'Lakshadweep' => 'LD',
    'Dadra and Nagar Haveli and Daman and Diu' => 'DN',
];
$stateShortCode = $stateCodes[$state] ?? $companystate;
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?></title>

  <!-- Search -->
  <meta name="description" content="<?= $description ?>">
  <link rel="canonical" href="<?= $url ?>">
  <meta name="robots" content="index, follow">
  <meta name="author" content="<?= $company3 ?>">
  <meta name="reply-to" content="<?= $replyToMail ?>">
  <meta name="geo.region" content="IN-<?= $stateShortCode ?>">
  <meta name="geo.placename" content="<?= $city ?>">

  <!-- Social sharing -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= $company3 ?>">
  <meta property="og:title" content="<?= $title ?>">
  <meta property="og:description" content="<?= $description ?>">
  <meta property="og:image" content="<?= $img ?>">
  <meta property="og:url" content="<?= $url ?>">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Browser chrome -->
  <meta name="theme-color" content="<?= $themeColor ?>">
  <link rel="icon" href="<?= base_url('assets/images/brand/sewika-icon.png') ?>" sizes="any">
  <link rel="apple-touch-icon" href="<?= base_url('assets/images/brand/sewika-icon.png') ?>">

  <!-- Fonts: Plus Jakarta Sans for headings, Inter for body text -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">

  <!-- Stylesheets. sewika.css must load last — it themes everything above it. -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0.36/dist/fancybox/fancybox.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/sewika.css') ?>">

  <!-- jQuery is required by the existing form scripts, so it loads up front. -->
  <script src="<?= base_url('assets/js/jquery-3.7.1.min.js') ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "MovingCompany",
    "name": "<?= $company3 ?>",
    "url": "<?= $url ?>",
    "logo": "<?= base_url('assets/images/brand/sewika-logo.png') ?>",
    "image": ["<?= $img ?>"],
    "telephone": "+91<?= $this->comp['phone'] ?>",
    "email": "<?= $this->comp['mail'] ?>",
    "priceRange": "₹₹",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "<?= $address1 ?>",
      "addressLocality": "<?= $address2 ?>",
      "postalCode": "<?= $postalCode ?>",
      "addressRegion": "<?= $addressRegion ?>",
      "addressCountry": "IN"
    },
    "aggregateRating": {
      "@type": "AggregateRating",
      "ratingValue": "<?= $ratingValue ?>",
      "ratingCount": "<?= $ratingCount ?>",
      "bestRating": "5",
      "worstRating": "1"
    },
    "review": [{
      "@type": "Review",
      "datePublished": "<?= $datePublished ?>",
      "reviewBody": "<?= $reviewBody ?>",
      "author": { "@type": "Person", "name": "<?= $reviewperson ?>" }
    }]
  }
  </script>
</head>

<body>
