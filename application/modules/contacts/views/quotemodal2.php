<div class="modal fade container custom-modal" id="qteModal" tabindex="-1" role="dialog" aria-labelledby="qteModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content quote-modal-content">

      <!-- Modal Header -->
      <div class="contact-form-header mb-3">
        <div class="row align-items-center">
          <div class="col-10">
            <span class="quote-title">📋 Get a Free Quote</span>
          </div>
          <div class="col-2 text-end">
            <button type="button" class="close btn quote-close" data-bs-dismiss="modal" aria-label="Close" onclick="setClose()">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Modal Form -->
      <form method="post" id="quotemodal" onsubmit="return false">
        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="form-group position-relative">
              <i class="fas fa-user-tie form-icon-top"></i>
              <input type="text" class="form-control ps-5" name="name" placeholder="Your Name">
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="form-group position-relative">
              <i class="fa-solid fa-phone form-icon-top"></i>
              <input type="tel" class="form-control ps-5" name="phone" placeholder="Mobile Number">
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="form-group position-relative">
              <i class="fa-solid fa-location-dot form-icon-top"></i>
              <input type="text" class="form-control ps-5" name="mfrom" placeholder="From">
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="form-group position-relative">
              <i class="fas fa-solid fa-thumbtack form-icon-top"></i>
              <input type="text" class="form-control ps-5" name="mto" placeholder="To">
            </div>
          </div>

          <div class="col-12 mb-3">
            <div class="form-group position-relative">
              <i class="fas fa-comment form-icon-top"></i>
              <textarea name="message" cols="30" rows="4" class="form-control ps-5" placeholder="Write Your Message"></textarea>
            </div>
          </div>
        </div>

        <div id="resultquotemodal" class="mb-3"></div>

        <!-- Buttons -->
        <div class="text-center">
          <button id="submitbquotemodal" type="submit" class="theme-btn text-white quote-submit">
            Submit <i class="far fa-paper-plane ms-1"></i>
          </button>
          <button onclick="$('#resultquotemodal').html('');" type="reset" class="theme-btn bg-white text-secondary quote-clear">
            Clear <i class="far fa-trash-alt ms-1"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<script type="text/javascript">
  $(function() {
    $('#submitbquotemodal').click(function() {
      $.ajax({
        type: "POST",
        url: "<?php echo site_url('contacts/booking') ?>",
        data: $("#quotemodal").serialize(),
        beforeSend: function() {
          $('#resultquotemodal').html('<p style="color:red" class="bg-white">Please wait...</p>');
        },
        success: function(data) {
          $('#resultquotemodal').empty();
          if (data == '1') {
            data = "<div class='alert alert-success'><p style='color:green;'>Thank you! Your quote request successfully submitted. We'll respond soon.</p></div>";
            $("#quotemodal").trigger('reset');
            gtag_report_conversion();
          }
          $('#resultquotemodal').html(data);
        }
      });
    });
  });
  
</script>