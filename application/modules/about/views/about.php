<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1>About Us</h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li>About US</li>
    </ul>
  </div>
</section>

<section id="about_us" class="about-section py-5">
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Text Content -->
      <div class="col-lg-6 mb-4 mb-lg-0">

        <h3 class="about-title">Welcome to Sewika <span>Packers and Movers</span></h3>
        <p class="about-text">
          Our Packers and Movers come with the top quality packing inventories to efficiently pack your manage goods to insure total security and safety of particulars. People can hire reputed Packers and Movers completely equipped with ultramodern tools and ways.
          This gate has tried to cover all the registered Packers & carriers in the entire recesses and corners of metropolitan metropolises.
        </p>
        <ul class="about-features">
          <li><i class="fas fa-check-circle"></i> Certified & Verified Professionals</li>
          <li><i class="fas fa-check-circle"></i> Door-to-Door Safe Delivery</li>
          <li><i class="fas fa-check-circle"></i> 24/7 Customer Support</li>
          <li><i class="fas fa-check-circle"></i> Affordable Pricing & No Hidden Charges</li>
        </ul>
        <a href="#qteModal" data-bs-target="#qteModal" data-bs-toggle="modal" class="btn btn-theme mt-3">Get a Free Quote</a>
      </div>

      <!-- Right Images -->
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6">
            <img src="<?=base_url()?>assets/images/aboutcompay.webp" alt="Packing team" class="img-fluid rounded shadow-sm" loading="lazy">
          </div>
          <div class="col-6">
            <img src="<?=base_url()?>assets/images/stock/warehouse-racking.webp" alt="Moving truck" class="img-fluid rounded shadow-sm" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $this->load->view('template/process.php'); ?>

<style>
  .about-section {
    background-color: #f8f9fa;
  }

  .about-subtitle {
    font-style: italic;
    color: #c12c19;
    font-size: 20px;
    font-weight: 500;
  }

  .about-title {
    font-size: 32px;
    font-weight: 700;
    color: #000;
    margin-bottom: 15px;
  }

  .about-title span {
    color: #c12c19;
  }

  .about-text {
    font-size: 18px;
    line-height: 1.7;
    color: #333;
  }

  .about-features {
    list-style: none;
    padding: 0;
    margin-top: 20px;
  }

  .about-features li {
    margin-bottom: 10px;
    font-weight: 500;
    color: #000;
  }

  .about-features li i {
    color: #10b981;
    margin-right: 8px;
  }

  .btn-theme {
    background-color: #c12c19;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    transition: all 0.3s ease-in-out;
  }

  .btn-theme:hover {
    background-color: #000;
    color: #fff;
  }
</style>