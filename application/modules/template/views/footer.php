<?php
/**
 * Site footer — shared by every public page.
 *
 * Company details come from the block in application/third_party/MX/Controller.php.
 *
 * NOTE: the "Popular Locations" city column that used to sit here has been
 * removed while city pages are switched off. The packers_movers module and its
 * routes are untouched, so it can be restored when those pages come back.
 */
$this->load->view('template/call_widget');
?>

<!-- Closing call to action -->
<section class="sw-cta sw-on-dark sw-section-tight">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <h2 class="mb-2">Get your moving cost in 10 minutes</h2>
        <p class="sw-lead mb-0">
          Tell us what you are moving and where. We will send a clear, itemised
          quote — no site visit needed for most homes.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a class="btn btn-accent btn-lg" href="<?= $this->comp['whatsapphtml'] ?>" target="_blank" rel="noopener">
          <i class="fab fa-whatsapp me-2"></i>Message on WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<footer class="sw-footer">
  <div class="container sw-section">
    <div class="row g-4">

      <!-- Brand + payment -->
      <div class="col-lg-4 col-md-6">
        <span class="sw-footer-logo mb-3">
          <img src="<?= base_url('assets/images/brand/sewika-logo.png') ?>"
               alt="<?= $company3 ?>" width="456" height="128">
        </span>
        <p class="mt-3">
          Household, office and vehicle relocation across India. Professional
          packing materials, trained crews and insured transit on every move.
        </p>
        <p class="mb-2 text-white">We accept</p>
        <div class="sw-payment">
          <img src="<?= base_url('assets/images/icon/payment_icons.png') ?>"
               alt="Accepted payment methods" loading="lazy">
        </div>
      </div>

      <!-- Quick links -->
      <div class="col-lg-2 col-md-6">
        <h4>Company</h4>
        <ul class="sw-footer-links">
          <li><a href="<?= site_url() ?>">Home</a></li>
          <li><a href="<?= site_url('about') ?>">About Us</a></li>
          <li><a href="<?= site_url('why-choose-us') ?>">Why Choose Us</a></li>
          <li><a href="<?= site_url('photo-gallery') ?>">Gallery</a></li>
          <li><a href="<?= site_url('blog') ?>">Blog</a></li>
          <li><a href="<?= site_url('reviews') ?>">Reviews</a></li>
          <li><a href="<?= site_url('contacts') ?>">Contact</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="col-lg-3 col-md-6">
        <h4>Services</h4>
        <ul class="sw-footer-links">
          <li><a href="<?= site_url('household-shifting') ?>">Household Shifting</a></li>
          <li><a href="<?= site_url('office-shifting') ?>">Office Shifting</a></li>
          <li><a href="<?= site_url('local-shifting') ?>">Local Shifting</a></li>
          <li><a href="<?= site_url('domestic-shifting') ?>">Domestic Shifting</a></li>
          <li><a href="<?= site_url('car-transportation-service') ?>">Car Transportation</a></li>
          <li><a href="<?= site_url('bike-transportation-service') ?>">Bike Transportation</a></li>
          <li><a href="<?= site_url('warehouse-and-storage-services') ?>">Warehouse &amp; Storage</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-3 col-md-6">
        <h4>Get in touch</h4>
        <ul class="sw-footer-contact">
          <li>
            <i class="fas fa-phone-alt"></i>
            <span><a href="<?= $this->comp['phonehtml'] ?>">+91 <?= $this->comp['phone'] ?></a></span>
          </li>
          <li>
            <i class="fas fa-envelope"></i>
            <span><a href="<?= $this->comp['mailhtml'] ?>"><?= $this->comp['mail'] ?></a></span>
          </li>
          <li>
            <i class="fas fa-location-dot"></i>
            <span><?= $address ?></span>
          </li>
          <li>
            <i class="fas fa-clock"></i>
            <span>Monday–Saturday, 9am–7pm<br>Sunday closed</span>
          </li>
        </ul>

        <div class="sw-social d-flex gap-2 mt-3">
          <a href="<?= $facebookhtml ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="<?= $instagramhtml ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="<?= $youtubehtml ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="<?= $linkedinhtml ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

    </div>
  </div>

  <div class="sw-footer-bottom">
    <div class="container py-3">
      <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <p class="mb-0">&copy; <?= date('Y') ?> <?= $company3 ?>. All rights reserved.</p>
        <ul class="list-unstyled d-flex flex-wrap gap-3 mb-0">
          <li><a href="<?= site_url('privacy-and-policy') ?>">Privacy Policy</a></li>
          <li><a href="<?= site_url('terms-and-conditions') ?>">Terms &amp; Conditions</a></li>
          <li><a href="<?= site_url('disclaimer') ?>">Disclaimer</a></li>
          <li><a href="<?= site_url('refund-policy') ?>">Refund Policy</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

<!-- Fancybox powers the lightbox on the photo gallery page. -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0.36/dist/fancybox/fancybox.umd.js"></script>
<script>
  Fancybox.bind("[data-fancybox='gallery']", { Thumbs: false });
</script>

<script src="<?= base_url('assets/js/sewika.js') ?>"></script>
</body>

</html>
