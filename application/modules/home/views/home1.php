<?php $this->load->view('contacts/quoteform.php'); ?>
<section id="about_us" class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0 welcome" data-aos="fade-right">
        <h2 class="fw-light text-dark">Welcome To Our</h2>
        <div class="mb-3">
          <h3 class="fw-bold fs-8" style="color:#c12c19;">
            VP Max <span class="text-primary">Packers and Movers</span> Company
          </h3>
          <hr class="mt-2 mb-3" style="width: 60px; border-top: 3px solid #c12c19;">
        </div>
        <p class="text-dark">
          Looking for reliable and efficient movers and packers in Madhya Pradesh, Delhi, Gurugram & all India?
          Look no further! Our dedicated team of professionals is here to make your moving experience seamless and stress-free.
        </p>
        <p class="text-dark">
          We are known for providing quality relocation services and customer satisfaction every time.
          Including packers and mover’s service we also offer car services, loading and unloading service, warehouse and insurance service.
        </p>
        <a href="<?= site_url("about") ?>" class="btn btn-outline-danger mt-2">Know More</a>
      </div>
      <div class="col-md-6 mt-4">
        <div class="image-hover-box">
          <img src="<?= base_url() ?>assets/images/service/service_1.webp" alt="VP Max Packers and Movers" class="img-fluid rounded shadow" loading="lazy" />
        </div>
      </div>
    </div>
  </div>
</section>
<section class="main-services bg-light py-5">
  <div class="container">
    <div class="row pb-4">
      <div class="col-md-8 offset-md-2 text-center">
        <h2 class="fw-bold mb-2" style="color:#c12c19;">Our Activity</h2>
        <hr style="width: 80px; margin: auto; border: 2px solid #64cee9;">
      </div>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up">
        <div class="sub-service-card h-100 d-flex flex-column">
          <a href="<?= site_url("car-transportation-service") ?>" class="d-flex flex-column h-100">
            <img src="<?= base_url() ?>assets/images/service/service_1.webp" alt="Car Transportation" class="img-fluid rounded-top" loading="lazy">
            <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
              <span class="service-title">Car Transportation</span>
              <p>Maintain safety of the customers.We are Comprehensively using it to make our clients feel proud of it. Avail of all our services at very affordable rated today.</p>
            </div>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
        <div class="sub-service-card h-100 d-flex flex-column">
          <a href="<?= site_url("domestic-shifting") ?>" class="d-flex flex-column h-100">
            <img src="<?= base_url() ?>assets/images/service/service_2.webp" alt="Domestic Shifting" class="img-fluid rounded-top" loading="lazy">
            <div class="p-3 d-flex flex-column justify-content-between">
              <span class="service-title">Domestic Shifting</span>
              <p>O ur Packers and Movers have been hand-picked for their moxie, professionalism, and courtesy.</p>
            </div>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
        <div class="sub-service-card h-100 d-flex flex-column">
          <a href="<?= site_url("household-shifting") ?>" class="d-flex flex-column h-100">
            <img src="<?= base_url() ?>assets/images/service/service_3.webp" alt="Household Shifting" class="img-fluid rounded-top" loading="lazy">
            <div class="p-3 d-flex flex-column justify-content-between">
              <span class="service-title">Household Shifting</span>
              <p>Packers and Carriers have the moxie in offering Packaging services to our guests in the india.</p>
            </div>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
        <div class="sub-service-card h-100 d-flex flex-column">
          <a href="<?= site_url("loading-and-unloading") ?>" class="d-flex flex-column h-100">
            <img src="<?= base_url() ?>assets/images/service/service_4.webp" alt="Loading and Unloading" class="img-fluid rounded-top" loading="lazy">
            <div class="p-3 d-flex flex-column justify-content-between ">
              <span class="service-title">Loading and Unloading</span>
              <p>Packers and Carriers is engaged in offering Loading Services to guests. These are executed by our professionals.</p>
            </div>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
        <div class="sub-service-card h-100 d-flex flex-column">
          <a href="<?= site_url("local-shifting") ?>" class="d-flex flex-column h-100">
            <img src="<?= base_url() ?>assets/images/service/service_5.webp" alt="Local Shifting" class="img-fluid rounded-top" loading="lazy">
            <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
              <span class="service-title">Local Shifting</span>
              <p>Carriers and Packers Provider offering Auto Carrier Service to our guests across all over the india.</p>
            </div>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="500">
        <div class="sub-service-card h-100 d-flex flex-column">
          <a href="<?= site_url("office-shifting") ?>" class="d-flex flex-column h-100">
            <img src="<?= base_url() ?>assets/images/service/service_6.webp" alt="Office Shifting" class="img-fluid rounded-top" loading="lazy">
            <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
              <span class="service-title">Office Shifting</span>
              <p>Packers and Carriers are give stylish commercial relocation services, office shifting services to guests.</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $this->load->view('template/charges.php'); ?>
<section class="price-list-section py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h3 class="fw-bold" style="color:#c12c19;">Rates, Charges for Packers and Movers in Sagar</h3>
      <hr>
    </div>
    <div class="table-responsive shadow rounded" style="overflow-x:auto;">
      <table class="table table-bordered table-striped">
        <thead class="text-white">
          <tr class="text-center">
            <th>Shifting Type</th>
            <th>Up to 50 KM</th>
            <th>Up to 500 KM</th>
            <th>Up to 1000 KM</th>
            <th>Up to 1500 KM</th>
            <th>Within 2500 KM</th>
          </tr>
        </thead>
        <tbody class="text-center">
          <tr>
            <th>1 BHK Home</th>
            <td>Rs 7,000 - 11,000</td>
            <td>Rs 12,000 - 16,000</td>
            <td>Rs 20,000 - 25,000</td>
            <td>Rs 26,000 - 32,000</td>
            <td>Rs 30,000 - 35,000</td>
          </tr>
          <tr>
            <th>2 BHK Home</th>
            <td>Rs 12,000 - 15,000</td>
            <td>Rs 20,000 - 23,000</td>
            <td>Rs 25,000 - 30,000</td>
            <td>Rs 32,000 - 40,000</td>
            <td>Rs 40,000 - 45,000</td>
          </tr>
          <tr>
            <th>3 BHK Home</th>
            <td>Rs 15,000 - 18,000</td>
            <td>Rs 25,000 - 30,000</td>
            <td>Rs 35,000 - 40,000</td>
            <td>Rs 45,000 - 50,000</td>
            <td>Rs 50,000 - 65,000</td>
          </tr>
          <tr>
            <th>4 BHK / Villa</th>
            <td>Rs 25,000 - 30,000</td>
            <td>Rs 35,000 - 40,000</td>
            <td>Rs 50,000 - 60,000</td>
            <td>Rs 55,000 - 65,000</td>
            <td>Rs 70,000 - 90,000</td>
          </tr>
          <tr>
            <th>Car Transportation</th>
            <td>Rs 9,000 - 11,500</td>
            <td>Rs 12,000 - 14,500</td>
            <td>Rs 17,000 - 20,000</td>
            <td>Rs 21,000 - 25,000</td>
            <td>–</td>
          </tr>
          <tr>
            <th>Bike Transportation</th>
            <td>Rs 3,000 - 7,000</td>
            <td>Rs 7,000 - 10,500</td>
            <td>Rs 10,000 - 15,000</td>
            <td>Rs 15,000 - 18,000</td>
            <td>–</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php $this->load->view('template/process.php'); ?>
<?php $this->load->view('template/location.php'); ?>