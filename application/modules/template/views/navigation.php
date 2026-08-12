<?php
/**
 * Top bar + main navigation — shared by every public page.
 *
 * The quote modal is loaded first so that the "Get a Quote" triggers below
 * have something to open. Its markup and submit handler are unchanged.
 *
 * NOTE: the city/location menu item is intentionally absent — city pages are
 * switched off for now. The routes and the packers_movers module are still in
 * place, so restoring the link is all that is needed to bring them back.
 */
$this->load->view('contacts/quotemodal');
?>

<!-- Top bar: contact details and rating. Hidden on small screens, where the
     same actions are available from the floating buttons in the footer. -->
<div class="sw-topbar d-none d-lg-block py-2">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between">

      <div class="d-flex align-items-center gap-4">
        <span class="sw-topbar-item">
          <i class="fas fa-phone-alt"></i>
          <a href="<?= $phonehtml ?>">+91 <?= $phone ?></a>
        </span>
        <span class="sw-topbar-item">
          <i class="fas fa-envelope"></i>
          <a href="<?= $mailhtml ?>"><?= $mail ?></a>
        </span>
        <span class="sw-topbar-item">
          <i class="fas fa-clock"></i>
          Mon–Sat, 9am–7pm
        </span>
      </div>

      <div class="d-flex align-items-center gap-3">
        <span class="sw-rating-chip">
          <span class="sw-stars">★★★★★</span>
          <?= $ratingValue ?>/5
        </span>
        <span class="sw-social d-flex gap-2">
          <a href="<?= $facebookhtml ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="<?= $instagramhtml ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="<?= $youtubehtml ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="<?= $linkedinhtml ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        </span>
      </div>

    </div>
  </div>
</div>

<!-- Main header. sticky-top keeps it in view; sewika.js adds a shadow on scroll. -->
<header class="sw-header sticky-top">
  <nav class="navbar navbar-expand-lg sw-nav py-2">
    <div class="container">

      <a class="navbar-brand sw-logo p-0" href="<?= site_url() ?>">
        <img src="<?= base_url('assets/images/brand/sewika-logo.png') ?>"
             alt="<?= $company3 ?>" width="456" height="128">
      </a>

      <button class="navbar-toggler border-0 shadow-none" type="button"
              data-bs-toggle="collapse" data-bs-target="#swMainNav"
              aria-controls="swMainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="swMainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

          <li class="nav-item"><a class="nav-link" href="<?= site_url() ?>">Home</a></li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">About</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= site_url('about') ?>">About Us</a></li>
              <li><a class="dropdown-item" href="<?= site_url('mission-and-vision') ?>">Mission &amp; Vision</a></li>
              <li><a class="dropdown-item" href="<?= site_url('why-choose-us') ?>">Why Choose Us</a></li>
              <li><a class="dropdown-item" href="<?= site_url('faqs') ?>">FAQs</a></li>
              <li><a class="dropdown-item" href="<?= site_url('iba-approved-packers') ?>">IBA Approved Packers</a></li>
              <li><a class="dropdown-item" href="<?= site_url('certificates') ?>">Our Certificates</a></li>
              <li><a class="dropdown-item" href="<?= site_url('payment-mode') ?>">Payment Modes</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">Services</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= site_url('household-shifting') ?>">Household Shifting</a></li>
              <li><a class="dropdown-item" href="<?= site_url('office-shifting') ?>">Office Shifting</a></li>
              <li><a class="dropdown-item" href="<?= site_url('local-shifting') ?>">Local Shifting</a></li>
              <li><a class="dropdown-item" href="<?= site_url('domestic-shifting') ?>">Domestic Shifting</a></li>
              <li><a class="dropdown-item" href="<?= site_url('international-shifting') ?>">International Shifting</a></li>
              <li><a class="dropdown-item" href="<?= site_url('car-transportation-service') ?>">Car Transportation</a></li>
              <li><a class="dropdown-item" href="<?= site_url('bike-transportation-service') ?>">Bike Transportation</a></li>
              <li><a class="dropdown-item" href="<?= site_url('loading-and-unloading') ?>">Loading &amp; Unloading</a></li>
              <li><a class="dropdown-item" href="<?= site_url('warehouse-and-storage-services') ?>">Warehouse &amp; Storage</a></li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link" href="<?= site_url('track-shipment') ?>">Track</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('photo-gallery') ?>">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('blog') ?>">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('reviews') ?>">Reviews</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('contacts') ?>">Contact</a></li>

          <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <a class="btn btn-accent" href="#qteModal" data-bs-toggle="modal">
              Get a Quote <i class="fas fa-arrow-right ms-1"></i>
            </a>
          </li>

        </ul>
      </div>

    </div>
  </nav>
</header>
