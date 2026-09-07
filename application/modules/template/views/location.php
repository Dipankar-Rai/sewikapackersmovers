<?php
$locations = [
  // [
  //   'name' => 'Delhi',
  //   'image' => 'delhi.jpg',
  //   'url' => site_url('delhi'),
  // ],
  // [
  //   'name' => 'Madhya Pradesh',
  //   'image' => 'madhya-pradesh.jpg',
  //   'url' => site_url('madhya-pradesh'),
  // ],
  // [
  //   'name' => 'Haryana',
  //   'image' => 'haryana.jpg',
  //   'url' => site_url('haryana'),
  // ],
  // [
  //   'name' => 'Telangana',
  //   'image' => 'telangana.jpg',
  //   'url' => site_url('telangana'),
  // ],
  // [
  //   'name' => 'Uttar Pradesh',
  //   'image' => 'uttar-pradesh.jpg',
  //   'url' => site_url('uttar-pradesh'),
  // ],
  // [
  //   'name' => 'Nagaland',
  //   'image' => 'nagaland.jpg',
  //   'url' => site_url('nagaland'),
  // ],
  // [
  //   'name' => 'Jharkhand',
  //   'image' => 'jharkhand.jpg',
  //   'url' => site_url('jharkhand'),
  // ],
  // [
  //   'name' => 'Maharashtra',
  //   'image' => 'maharashtra.jpg',
  //   'url' => site_url('maharashtra'),
  // ],
  // [
  //   'name' => 'Kerala',
  //   'image' => 'kerala.jpg',
  //   'url' => site_url('kerala'),
  // ],
  // [
  //   'name' => 'Tamil Nadu',
  //   'image' => 'tamil-nadu.jpg',
  //   'url' => site_url('tamil-nadu'),
  // ],
  [
    'name' => 'West Bengal',
    'image' => 'west-bengal.jpg',
    'url' => site_url('west-bengal'),
  ],
  // [
  //   'name' => 'Karnataka',
  //   'image' => 'karnataka.jpg',
  //   'url' => site_url('karnataka'),
  // ],
  // [
  //   'name' => 'Odisha',
  //   'image' => 'odisha.jpg',
  //   'url' => site_url('odisha'),
  // ],
  // [
  //   'name' => 'Rajasthan',
  //   'image' => 'rajasthan.jpg',
  //   'url' => site_url('rajasthan'),
  // ],
  // [
  //   'name' => 'Gujrat',
  //   'image' => 'gujrat.jpg',
  //   'url' => site_url('gujarat'),
  // ],
  // [
  //   'name' => 'Chhattisgarh',
  //   'image' => 'chhattisgarh.jpg',
  //   'url' => site_url('chhattisgarh'),
  // ],
  // [
  //   'name' => 'Bihar',
  //   'image' => 'bihar.jpg',
  //   'url' => site_url('bihar'),
  // ],
  // [
  //   'name' => 'Assam',
  //   'image' => 'assam.jpg',
  //   'url' => site_url('assam'),
  // ],
  // [
  //   'name' => 'Punjab',
  //   'image' => 'punjab.jpg',
  //   'url' => site_url('punjab'),
  // ],
  // [
  //   'name' => 'Goa',
  //   'image' => 'goa.jpg',
  //   'url' => site_url('goa'),
  // ],
  // [
  //   'name' => 'Uttarakhand',
  //   'image' => 'uttarakhand.jpg',
  //   'url' => site_url('uttarakhand'),
  // ],
  // [
  //   'name' => 'Arunachal Pradesh',
  //   'image' => 'arunachal-pradesh.jpg',
  //   'url' => site_url('arunachal-pradesh'),
  // ],
  // [
  //   'name' => 'Manipur',
  //   'image' => 'manipur.jpg',
  //   'url' => site_url('manipur'),
  // ],
  // [
  //   'name' => 'Meghalaya',
  //   'image' => 'meghalaya.jpg',
  //   'url' => site_url('meghalaya'),
  // ],
  // [
  //   'name' => 'Mizoram',
  //   'image' => 'mizoram.jpg',
  //   'url' => site_url('mizoram'),
  // ],
  // [
  //   'name' => 'Tripura',
  //   'image' => 'tripura.jpg',
  //   'url' => site_url('tripura'),
  // ],
  // [
  //   'name' => 'Sikkim',
  //   'image' => 'sikkim.jpg',
  //   'url' => site_url('sikkim'),
  // ],
  // [
  //   'name' => 'Jammu & Kashmir',
  //   'image' => 'jammu-kashmir.jpg',
  //   'url' => site_url('jammu-kashmir'),
  // ],
  // [
  //   'name' => 'Andhra Pradesh',
  //   'image' => 'andhra-pradesh.jpg',
  //   'url' => site_url('andhra-pradesh'),
  // ],
  // [
  //   'name' => 'Himachal Pradesh',
  //   'image' => 'himachal-pradesh.jpg',
  //   'url' => site_url('himachal-pradesh'),
  // ],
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