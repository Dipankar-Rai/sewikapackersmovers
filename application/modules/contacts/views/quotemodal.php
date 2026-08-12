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
        <?php
        if (@$state == 'India') {
          $state = '';
        } else if (@$state == 'Delhi' || @$city == 'Delhi') {
          $state = 'India';
        } ?>
              <!-- <input type="text" class="form-control ps-5" name="mfrom" placeholder="From"> -->
          <input type="text" id="mf1_input" placeholder="Moving From" class="form-control ps-5" autocomplete="off"
            >
          <div id="mf1_suggestions" class="list-group" style="display:none;">
          </div>
          <input type="hidden" name="mf1city" value="<?= @$city ?>" id="mf1city">
          <input type="hidden" name="mf1state" value="<?= @$state ?>" id="mf1state">
          <input type="hidden" name="mf1_address" value="<?= @$city ?>, <?= @$state ?>" id="mf1_address">
                      
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="form-group position-relative">
              <i class="fas fa-solid fa-thumbtack form-icon-top"></i>
              <!-- <input type="text" class="form-control ps-5" name="mto" placeholder="To"> -->
          <input type="text" id="mt1_input" placeholder="Moving To" class="form-control ps-5" autocomplete="off">
          <div id="mt1_suggestions" class="list-group" style="display:none;">
          </div>
          <input type="hidden" name="mt1city" id="mt1city">
          <input type="hidden" name="mt1state" id="mt1state">
          <input type="hidden" name="mt1_address" id="mt1_address">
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
          <button id="submitbquotemodal" type="submit" class="theme-btn text-white quote-submit mb-2">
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
<script type="text/javascript">
  function showLoading(box) {
    box
      .html(`
      <div class="list-group-item text-muted  text-center">
        <span class="spinner-border spinner-border-sm"></span>
        Loading...
      </div>
    `)
      .show();
  }

  function initAutocomplete(prefix) {
    let timer = null;

    const input = $('#' + prefix + '_input');
    const box = $('#' + prefix + '_suggestions');
    console.log("called");
    input.on('input', function () {
      const q = this.value.trim();
      clearTimeout(timer);

      if (q.length < 2) {
        box.hide();
        return;
      }
      showLoading(box);
      timer = setTimeout(() => {
        $.post(
          "<?= site_url('places/autocomplete') ?>",
          { q },
          function (list) {
            renderSuggestions(list, prefix);
          },
          'json'
        ).fail(() => {
          box.html(`
        <div class="list-group-item text-danger">
          Failed to load suggestions
        </div>
      `);
        });
      }, 300);
    });

    function renderSuggestions(list, prefix) {
      box.empty();

      if (!Array.isArray(list) || !list.length) {
        box.html(`
          <div class="list-group-item text-muted">
            No locations found
          </div>
        `);
        return;
      }

      list.forEach(item => {
        box.append(`
<button type="button"
        class="list-group-item list-group-item-action d-flex align-items-start gap-2"
        data-id="${item.id}">

    <i class="fa-solid fa-location-dot text-primary mt-1"></i>

    <div class="text-start small">
        ${item.text}
    </div>

</button>
`);
      });

      box.show();
    }


    box.on('click', 'button', function () {
      const placeId = $(this).data('id');
      box.hide();

      $.post(
        "<?= site_url('places/details') ?>",
        { id: placeId },
        function (place) {
          assignPlace(place, prefix);
        },
        'json'
      );
    });
  }

  function assignPlace(place, prefix) {
    let city = "", state = "";
    console.log(place);
    console.log(prefix);

    place.addressComponents.forEach(c => {
      if (
        c.types.includes("locality") ||
        c.types.includes("administrative_area_level_2") ||
        c.types.includes("postal_town") ||
        c.types.includes("sublocality")
      ) {
        if (!city) city = c.longText;
      }

      if (c.types.includes("administrative_area_level_1")) {
        state = c.longText;
      }
    });

    $('#' + prefix + '_input').val(place.formattedAddress);
    $('#' + prefix + 'city').val(city);
    $('#' + prefix + 'state').val(state);
    $('#' + prefix + '_address').val(place.formattedAddress);

    console.log(prefix.toUpperCase(), { city, state });
  }

  // INIT BOTH
  initAutocomplete('mf1');
  initAutocomplete('mt1');
</script>
<style>
  #mf1_suggestions,
#mt1_suggestions{
    position:absolute;
    top:100%;
    left:0;
    width:100%;
    z-index:999999;
    background:#fff;
    border:1px solid #dee2e6;
    border-radius:.375rem;
    max-height:250px;
    overflow-y:auto;
}

#mf1_suggestions .list-group-item,
#mt1_suggestions .list-group-item{
    border:0;
    border-bottom:1px solid #eee;
    padding:.85rem 1rem;
    white-space:normal;
    word-break:break-word;
}

#mf1_suggestions .list-group-item:last-child,
#mt1_suggestions .list-group-item:last-child{
    border-bottom:0;
}

#mf1_suggestions button,
#mt1_suggestions button{
    width:100%;
    text-align:left;
}
</style>