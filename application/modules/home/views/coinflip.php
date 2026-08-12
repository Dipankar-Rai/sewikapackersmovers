<section class="py-5">
  <?php
  $features = [
    [
      "img" => "isoregistered.png",
      "title" => "ISO 9001:2015",
      "desc" => "Certificate No: <b>E21421615228</b>, for Courier Services, Packers & Movers, Transportation and Storage of Goods."
    ],
    [
      "img" => "googlerating.png",
      "title" => "4.8 Star Ratings",
      "desc" => "We have been rated 4.8 stars by our valuable clients (247426+) in multiple platforms like Google, Facebook etc."
    ],
    [
      "img" => "trademark.png",
      "title" => "Registered Trademark",
      "desc" => "Our Logo is registered under the Trade Marks Act 1999."
    ],
    [
      "img" => "since2003.png",
      "title" => "23+ Years of Trust",
      "desc" => "Since 2003, we are serving across the country as one of the best Packers and Movers company."
    ]
  ];
  ?>

  <div class="container py-4" itemscope itemtype="https://schema.org/MovingCompany">

    <!-- Core Business Info -->
    <meta itemprop="name" content="VP MAX PACKERS AND MOVERS">
    <meta itemprop="url" content="https://vpmaxpackersandmovers.com/">
    <meta itemprop="logo" content="https://vpmaxpackersandmovers.com/assets/images/vplogomaxx.png">

    <!-- Certifications -->
    <div itemprop="hasCredential" itemscope itemtype="https://schema.org/EducationalOccupationalCredential">
      <meta itemprop="name" content="ISO 9001:2015 Certification">
      <meta itemprop="credentialCategory" content="Certification">
    </div>

    <!-- Trademark -->
    <!-- <div itemprop="hasCredential" itemscope itemtype="https://schema.org/EducationalOccupationalCredential">
      <meta itemprop="name" content="Registered Trademark">
      <meta itemprop="credentialCategory" content="Trademark">
      <meta itemprop="identifier" content="4939471">
    </div> -->

    <meta itemprop="award" content="Government Registered Company">
    <div class="row g-4 text-center">

      <?php foreach ($features as $item): ?>
        <div class="col-12 col-md-3">
          <div class="p-3 h-100 rounded bg-white shadow-sm text-center" itemprop="additionalProperty" itemscope
            itemtype="https://schema.org/PropertyValue">
            <div class="coin-wrapper mb-3">
              <img src="<?= base_url('assets/images/icon/' . $item['img']) ?>" alt="<?= $item['title']; ?>"
                class="coin-img img-fluid" itemprop="image">
            </div>
            <p class="fw-bold fs-5 text-center" itemprop="name">
              <?= $item['title']; ?>
            </p>
            <p class="small text-muted mb-0">
              <?= $item['desc']; ?>
            </p>
            <meta itemprop="value" content="<?= strip_tags($item['title']); ?>">
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>