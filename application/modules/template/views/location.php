<?php
// The list of states lives in locations_list.php so /sitemap.xml reads the same one.
$locations = include __DIR__ . '/locations_list.php';
foreach ($locations as &$location) {
  $location['url'] = site_url($location['slug']);
}
unset($location);
?>
<section class="branches-section">
  <div class="container">
    <div class="text-center mb-5">
      <h3 class="section-title">Our <span class="fw-bold" style="color: #d90429;">Location</span></h3>
      <p class="text-muted text-center">Serving across major cities in India</p>
    </div>
    <div class="row g-4">
      <?php foreach ($locations as $location): ?>
        <div class="col-6 col-md-3">
          <a href="<?= $location['url'] ?>" class="location-card">
            <img src="<?= base_url('assets/images/state/' . $location['image']) ?>" alt="location <?= $location['name'] ?>" class="img-fluid rounded" loading="lazy">
            <span class="mt-2 state-heading"><?= $location['name'] ?></span>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>