<?php $this->load->view('contacts/quotemodal.php') ?>
<div class="top-logo-section d-none d-lg-block">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-12">
        <div class="row">
          <div class="col-lg-12 col-12">
            <div class="top-logo-box b24hrs d-none-1"><i class="far fa-envelope"></i> <a href="<?= ($mailhtml) ?>"><?= ($mail) ?></a></div>
          </div>
          <div class="col-lg-12 col-12">
            <div class="top-logo-box b24hrs d-none-1"><i class="fa fa-phone"></i> <a href="<?= ($phonehtml) ?>">+91 <?= ($phone) ?></a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-12">
        <div class="row">
          <div class="col-lg-12 col-12">
            <div class="top-logo-box b24hrs d-none-1 mb-0">
              <p class="mb-0"><a href="<?= site_url("avoid-fraud-packers-and-movers") ?>">Beware of Online Frauds</a> | <a href="<?= site_url("branch-address") ?>">Branch Address</a> | <a href="#qteModal" data-bs-target="#qteModal" data-bs-toggle="modal">Request a Quote</a></p>
            </div>
          </div>
          <div class="col-lg-12 col-12">
            <div class="top-logo-box b24hrs d-none-1"><a class="btn btn-sm btn-info blinking" href="<?= site_url("branch-address") ?>" style="font-size: 15px;padding: 2px 7px;margin-top: 3px"><i class="fa fa-map"></i> Select Nearest Branch</a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-2 d-none d-lg-block">
        <div class="top-logo-box top-logo-box-1 b24hrs"><span>Social Media</span>
          <ul class="social-icon">
            <li>
              <a href="https://www.facebook.com/VPMAX.Packers.Movers.Madhya.Pradesh" aria-label="Facebook - VP Max Packers and Movers" target="_blank" rel="noopener">
                <i class="fab fa-facebook" style="color:#2c60ed;"></i>
              </a>
            </li>
            <li>
              <a href="https://www.instagram.com/vpmaxpackersandmovers?igsh=MWg2dzcxd3BoZjc1eg==" aria-label="Instagram - VP Max Packers and Movers" target="_blank" rel="noopener">
                <i class="fab fa-instagram" style="color:#f70081;"></i>
              </a>
            </li>
            <li>
              <a href="https://youtube.com/@vpmaxpackersandmovers?si=w87nAct1AzxpiPWo" aria-label="YouTube - VP Max Packers and Movers" target="_blank" rel="noopener">
                <i class="fab fa-youtube" style="color:#f40002;"></i>
              </a>
            </li>
            <li>
              <a href="https://pin.it/7b3lLMo" aria-label="Pinterest - VP Max Packers and Movers" target="_blank" rel="noopener">
                <i class="fab fa-pinterest" style="color:#e50003;"></i>
              </a>
            </li>
            <li>
              <a href="https://x.com/vpmaxpackers?t=opooyR-BeqDQCXw8251aTA&s=09" aria-label="Twitter - VP Max Packers and Movers" target="_blank" rel="noopener">
                <i class="fab fa-twitter" style="color:#1a93eb;"></i>
              </a>
            </li>
            <li>
              <a href="https://www.linkedin.com/in/vpmax-packers-18245b319/recent-activity/all/" aria-label="LinkedIn - VP Max Packers and Movers" target="_blank" rel="noopener">
                <i class="fab fa-linkedin" style="color:#026bb6;"></i>
              </a>
            </li>
            <li>
              <a href="https://www.snapchat.com/add/vpmaxpackers?share_id=kgQiIqSanu8&locale=en-IN" aria-label="Snapchat - VP Max Packers and Movers" target="_blank" rel="noopener">
                <i class="fab fa-snapchat" style="color:#d0ba33;"></i>
              </a>
            </li>
          </ul>

        </div>
      </div>
    </div>
  </div>
</div>
<header id="header" class="d-flex align-items-center justify-content-between menu-wrapper">
  <div class="container d-flex align-items-center justify-content-between">
    <div class=""><a href="<?= site_url("") ?>"><img class="main-logo" src="<?= base_url() ?>assets/images/vplogomaxx.png" alt="vp max packers and movers for house and office shifting" loading="lazy"></a></div>
    <div class="d-flex align-items-center d-lg-none ">
      <a href="<?= site_url("search") ?>" aria-label="Search Bar" class="search-icon-btn me-2">
        <i class="fas fa-search"></i>
      </a>
      <div class="toggle_container" onclick="myFunction(this)">
        <div class="bar1"></div>
        <div class="bar2"></div>
        <div class="bar3"></div>
      </div>
    </div>
    <ul class="menu_design1">
      <li><a href="<?= site_url("") ?>">Home</a></li>
      <li class="menu_one1"><a href="#" onclick="return false;" class="has-submenu">About</a>
        <i class="fa fa-fw fa-chevron-down"></i>
        <ul class="submenu_one1 dropdown1">
          <li class="menu_two2"><a href="<?= site_url("about") ?>">About Us</a></li>
          <li class="menu_two2"><a href="<?= site_url("mission-and-vision") ?>">Mission And Vision</a></li>
          <li class="menu_two2"><a href="<?= site_url("faqs") ?>">FAQs</a></li>
          <li class="menu_two2"><a href="<?= site_url("iba-approved-packers") ?>">IBA Approved Packers</a></li>
          <li class="menu_two2"><a href="<?= site_url("track-shipment") ?>">Track Consignment</a></li>
          <li class="menu_two2"><a href="<?= site_url("certificates") ?>">Our Cretificates</a></li>
          <li class="menu_two2"><a href="<?= site_url("payment-mode") ?>">Payment</a></li>

        </ul>
      </li>
      <li class="menu_one1"><a href="#" onclick="return false;" class="has-submenu">Services</a>
        <i class="fa fa-fw fa-chevron-down"></i>
        <ul class="submenu_one1 dropdown1" style="height: 240px;">
          <li class="menu_two2"><a href="<?= site_url("car-transportation-service") ?>">Car Transportation</a></li>
          <li class="menu_two2"><a href="<?= site_url("bike-transportation-service") ?>">Bike Transportation</a></li>
          <li class="menu_two2"><a href="<?= site_url("domestic-shifting") ?>">Domestic Shifting</a></li>
          <li class="menu_two2"><a href="<?= site_url("international-shifting") ?>">International Shifting</a></li>
          <li class="menu_two2"><a href="<?= site_url("household-shifting") ?>">Household Shifting</a></li>
          <li class="menu_two2"><a href="<?= site_url("loading-and-unloading") ?>">Loading and Unloading</a></li>
          <li class="menu_two2"><a href="<?= site_url("local-shifting") ?>">Local Shifting</a></li>
          <li class="menu_two2"><a href="<?= site_url("office-shifting") ?>">Office Shifting</a></li>
          <li class="menu_two2"><a href="<?= site_url("warehouse-and-storage-services") ?>">Warehouse & Storage Services</a></li>
        </ul>
      </li>
      <li><a href="<?= site_url("photo-gallery") ?>">Gallery</a></li>
      <li><a href="<?= site_url("our-location") ?>">Location</a></li>
      <li><a aria-label="link" href="<?= site_url("blog") ?>">Our Blog</a></li>
      <li><a aria-label="link" href="<?= site_url("reviews") ?>">Review</a></li>
      <li><a href="<?= site_url("contacts") ?>">Contact Us</a></li>
    </ul>
    <div class="d-flex align-items-center ">
      <a href="<?= site_url('search') ?>" class="search-icon-btn me-2 d-none d-xl-block" aria-label="Search">
        <i class="bi bi-search"></i>
      </a>
      <a href="#qteModal" data-bs-target="#qteModal" data-bs-toggle="modal" class="get-quote-btn d-none d-xl-block">
        Get A Quote <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>
</header>