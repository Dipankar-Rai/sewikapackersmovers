<?php
/**
 * Certificates page.
 *
 * This page used to publish twelve scanned certificates. Every one of them was
 * a real registration document belonging to the site's previous operator, and
 * carried that company's UDYAM number, registered address, phone and email —
 * so under the Sewika name the page was presenting somebody else's legal
 * paperwork as its own. The scans have been removed.
 *
 * What is shown instead is the credentials list from the company details block
 * in application/third_party/MX/Controller.php. Once Sewika's own certificate
 * scans exist, drop them in assets/images/certificates/ and set 'file' on the
 * matching entry there — the card will show the image again automatically.
 */
?>
<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1>Our Certificates</h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li>Our Certificates</li>
    </ul>
  </div>
</section>

<section class="certificate-section sw-section-sm">
  <div class="container">

    <div class="text-center mb-5">
      <span class="sw-eyebrow justify-content-center">Credentials</span>
      <h1 class="sw-h2 mt-2">Registrations and certifications</h1>
      <p class="sw-lead mx-auto">
        <?= $company3 ?> has been moving households and offices since <?= $foundedYear ?>.
        These are the registrations we operate under. Copies are available on request
        before you book — just ask.
      </p>
    </div>

    <div class="row g-4">
      <?php foreach ($credentials as $cred): ?>
        <div class="col-lg-4 col-md-6">
          <div class="sw-feature-card h-100 p-4 border rounded-4 bg-white shadow-sm">

            <?php if (!empty($cred['file'])): ?>
              <a href="<?= base_url('assets/images/certificates/' . $cred['file']) ?>"
                 data-fancybox="certificates" class="d-block mb-3">
                <img src="<?= base_url('assets/images/certificates/' . $cred['file']) ?>"
                     class="img-fluid rounded border" loading="lazy"
                     alt="<?= htmlspecialchars($cred['name'], ENT_QUOTES) ?> — <?= $company3 ?>">
              </a>
            <?php else: ?>
              <span class="sw-icon-tile mb-3 d-inline-flex align-items-center justify-content-center">
                <i class="fa-solid <?= $cred['icon'] ?>"></i>
              </span>
            <?php endif ?>

            <h3 class="sw-h3 fs-5 mb-1"><?= $cred['name'] ?></h3>
            <p class="sw-text-muted small mb-2 font-monospace"><?= $cred['number'] ?></p>
            <p class="mb-0"><?= $cred['note'] ?></p>
          </div>
        </div>
      <?php endforeach ?>
    </div>

    <div class="alert alert-light border mt-5 mb-0">
      <p class="mb-2">
        <strong>Want to verify us before booking?</strong>
        Ask for our GST certificate and incorporation document and we will email them across.
      </p>
      <p class="mb-0">
        Call <a href="<?= $phonehtml ?>">+91 <?= $phone ?></a>
        or email <a href="<?= $mailhtml ?>"><?= $mail ?></a>.
      </p>
    </div>

  </div>
</section>

<style>
  .sw-icon-tile {
    width: 56px;
    height: 56px;
    border-radius: .75rem;
    background: var(--sw-orange-050, #fff3ec);
    color: var(--sw-orange, #f0600c);
    font-size: 1.25rem;
  }
</style>
