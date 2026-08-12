<?php
$locations = [
  [
    'name' => 'Delhi',
    'image' => 'delhi.jpg',
    'url' => site_url('delhi'),
  ],
  [
    'name' => 'Bhopal',
    'image' => 'bhopal.jpg',
    'url' => site_url('bhopal'),
  ],
  [
    'name' => 'Madhya Pradesh',
    'image' => 'madhya-pradesh.jpg',
    'url' => site_url('madhya-pradesh'),
  ],
  [
    'name' => 'Ghaziabad',
    'image' => 'ghaziabad.webp',
    'url' => site_url('ghaziabad'),
  ],
  [
    'name' => 'Haryana',
    'image' => 'haryana.jpg',
    'url' => site_url('haryana'),
  ],
  [
    'name' => 'Chandigarh',
    'image' => 'chandigarh.jpg',
    'url' => site_url('chandigarh'),
  ],
  [
    'name' => 'Telangana',
    'image' => 'telangana.jpg',
    'url' => site_url('telangana'),
  ],
  [
    'name' => 'Uttar Pradesh',
    'image' => 'uttar-pradesh.jpg',
    'url' => site_url('uttar-pradesh'),
  ],
  [
    'name' => 'Nagaland',
    'image' => 'nagaland.jpg',
    'url' => site_url('nagaland'),
  ],
  [
    'name' => 'Jharkhand',
    'image' => 'jharkhand.jpg',
    'url' => site_url('jharkhand'),
  ],
  [
    'name' => 'Maharashtra',
    'image' => 'maharashtra.jpg',
    'url' => site_url('maharashtra'),
  ],
  [
    'name' => 'Kerala',
    'image' => 'kerala.jpg',
    'url' => site_url('kerala'),
  ],
  [
    'name' => 'Tamil Nadu',
    'image' => 'tamil-nadu.jpg',
    'url' => site_url('tamil-nadu'),
  ],
  [
    'name' => 'West Bengal',
    'image' => 'west-bengal.jpg',
    'url' => site_url('west-bengal'),
  ],
  [
    'name' => 'Karnataka',
    'image' => 'karnataka.jpg',
    'url' => site_url('karnataka'),
  ],
  [
    'name' => 'Odisha',
    'image' => 'odisha.jpg',
    'url' => site_url('odisha'),
  ],
  [
    'name' => 'Rajasthan',
    'image' => 'rajasthan.jpg',
    'url' => site_url('rajasthan'),
  ],
  [
    'name' => 'Gujrat',
    'image' => 'gujrat.jpg',
    'url' => site_url('gujarat'),
  ],
  [
    'name' => 'Chhattisgarh',
    'image' => 'chhattisgarh.jpg',
    'url' => site_url('chhattisgarh'),
  ],
  [
    'name' => 'Bihar',
    'image' => 'bihar.jpg',
    'url' => site_url('bihar'),
  ],
  [
    'name' => 'Indore',
    'image' => 'indore.jpg',
    'url' => site_url('indore'),
  ],
  [
    'name' => 'Ujjain',
    'image' => 'ujjain.jpg',
    'url' => site_url('ujjain'),
  ],
  [
    'name' => 'Dewas',
    'image' => 'dewas.jpg',
    'url' => site_url('dewas'),
  ],
  [
    'name' => 'Sagar',
    'image' => 'sagar.jpg',
    'url' => site_url('sagar'),
  ],
  [
    'name' => 'Jabalpur',
    'image' => 'jabalpur.jpg',
    'url' => site_url('jabalpur'),
  ],
  [
    'name' => 'Pune',
    'image' => 'bihar.jpg',
    'url' => site_url('pune'),
  ],
  [
    'name' => 'Nagpur',
    'image' => 'nagpur.jpg',
    'url' => site_url('nagpur'),
  ],
  [
    'name' => 'Wardha',
    'image' => 'wardha.jpg',
    'url' => site_url('wardha'),
  ],
  [
    'name' => 'Mumbai',
    'image' => 'mumbai.webp',
    'url' => site_url('mumbai'),
  ],
  [
    'name' => 'gurugram',
    'image' => 'gurugram.jpg',
    'url' => site_url('gurugram'),
  ]
];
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