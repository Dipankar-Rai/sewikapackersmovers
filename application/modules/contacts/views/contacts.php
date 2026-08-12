<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1>Contact Us</h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li>Contacts</li>
    </ul>
  </div>
</section>

<!-- Contact Us Section -->
<section class="contact-section py-5">
  <div class="container">
    <div class="row g-5 align-items-start">

      <!-- Contact Form -->
      <div class="col-lg-6">
        <div class="contact-box shadow rounded-4 border border-light border-2 p-5 bg-white">
          <h2 class="mb-4 text-danger fw-bold">Get in Touch</h2>
          <form id="contactForm" onsubmit="return false">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-user text-danger"></i></span>
                <input type="text" class="form-control rounded-end" id="name" name="name" placeholder="John Doe">
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="fas fa-envelope text-danger"></i></span>
                  <input type="email" class="form-control rounded-end" id="email" name="email" placeholder="you@example.com">
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="fas fa-phone text-danger"></i></span>
                  <input type="text" class="form-control rounded-end" id="phone" name="phone" placeholder="+91-90000 00000">
                </div>
              </div>
            </div>

            <div class="mb-4">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" name="message" rows="4" placeholder="Your message here..."></textarea>
            </div>

            <div id="defaultMessage" class="mb-3"></div>

            <button type="submit" id="contactSubmit" class="btn btn-danger w-100 fw-semibold rounded-pill shadow-sm">
              <i class="fas fa-paper-plane me-2"></i>Send Message
            </button>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-6">
        <div class="ps-lg-4">
          <h3 class="text-dark fw-bold mb-4">Our Office</h3>

          <div class="info-box d-flex align-items-start mb-4 p-3 rounded-3 border transition">
            <div class="icon-box me-3">
              <i class="fas fa-map-marker-alt fa-lg text-danger"></i>
            </div>
            <div>
              <p class="mb-1 fw-semibold">Head Office</p>
              <p class="mb-0 text-muted contact-font"><?=($address)?></p>
            </div>
          </div>

          <!-- Phone -->
          <div class="info-box d-flex align-items-start mb-4 p-3 rounded-3 border transition">
            <div class="icon-box me-3">
              <i class="fas fa-phone-alt fa-lg text-danger"></i>
            </div>
            <div>
              <p class="mb-1 fw-semibold">Call Us</p>
              <a href="<?=($phonehtml)?>" class="text-dark text-decoration-none contact-font"><?=($phone)?></a>
            </div>
          </div>

          <div id="defaultMessage"></div>

          <!-- Email -->
          <div class="info-box d-flex align-items-start p-3 rounded-3 border transition">
            <div class="icon-box me-3">
              <i class="fas fa-envelope fa-lg text-danger"></i>
            </div>
            <div>
              <p class="mb-1 fw-semibold">Email</p>
              <a href="<?=($mail)?>" class="text-dark text-decoration-none contact-font"><?=($mailhtml)?></a>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<script type="text/javascript">
  $(function() {
    $('#contactSubmit').click(function() {
      $.ajax({
        type: "POST",
        url: "<?php echo site_url('contacts/contact') ?>",
        data: $("#contactForm").serialize(),
        beforeSend: function() {
          $('#defaultMessage').html('<p style="color:red">Please wait...</p>');
        },
        success: function(data) {
          $('#defaultMessage').empty();
          if (data == '1') {
            data = "<div class='alert alert-success'><p style='color:green;'>We'll respond soon.</p></div>";
            $("#contactForm").trigger('reset');
            gtag_report_conversion();
          }

          $('#defaultMessage').html(data);
          setTimeout(function() {
            $('#defaultMessage').empty();
          }, 3000);
        },

      });
    });
  });
</script>

<?php $this->load->view('template/allindiabranch.php'); ?>