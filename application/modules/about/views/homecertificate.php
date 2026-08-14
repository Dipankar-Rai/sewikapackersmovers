<?php
/**
 * Credentials strip, shown on the home page.
 *
 * Previously four scanned certificates belonging to the site's former operator,
 * opened in a lightbox. Those scans carried that company's registration number
 * and contact details, so they have been removed — see the note at the top of
 * about/views/certificate.php.
 *
 * The first four entries of the credentials list from the company details block
 * are shown here instead, linking through to the full page.
 */
?>
<section class="certificate-section sw-section-sm">
  <div class="container">

    <div class="text-center mb-4">
      <span class="sw-eyebrow justify-content-center">Verified</span>
      <h2 class="sw-h2 mt-2">Our <span class="sw-text-accent">certifications</span></h2>
      <p class="sw-lead mx-auto">
        Registered, insured and documented — copies available on request before you book.
      </p>
    </div>

    <div class="row g-3">
      <?php foreach (array_slice($credentials, 0, 4) as $cred): ?>
        <div class="col-md-3 col-6">
          <div class="h-100 p-3 p-md-4 border rounded-4 bg-white shadow-sm text-center">
            <span class="sw-cred-icon mb-3 d-inline-flex align-items-center justify-content-center">
              <i class="fa-solid <?= $cred['icon'] ?>"></i>
            </span>
            <h3 class="fs-6 fw-bold mb-1"><?= $cred['name'] ?></h3>
            <p class="small sw-text-muted mb-0"><?= $cred['note'] ?></p>
          </div>
        </div>
      <?php endforeach ?>
    </div>

    <p class="text-center mt-4 mb-0">
      <a href="<?= site_url('certificates') ?>" class="btn btn-outline-primary">
        See all credentials
      </a>
    </p>

  </div>
</section>

<style>
  .sw-cred-icon {
    width: 48px;
    height: 48px;
    border-radius: .75rem;
    background: var(--sw-navy-050, #eef2fa);
    color: var(--sw-navy, #001845);
    font-size: 1.125rem;
  }
</style>
