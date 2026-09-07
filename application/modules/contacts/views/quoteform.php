<?php
/**
 * Inline "moving cost estimate" form, loaded by the service, city and company
 * pages.
 *
 * Only the city and location pages set $city and $state. The shared pages —
 * Why Choose Us, the service pages, the single review page — load this form
 * without either, so both are resolved to a local default here instead of
 * being read straight out of the parent view's scope.
 */
$quoteCity  = isset($city)  ? trim($city)  : '';
$quoteState = isset($state) ? trim($state) : '';

// Carried over from the location pages: "India" is not a state, and the Delhi
// pages label themselves nationally.
if ($quoteState === 'India') {
    $quoteState = '';
} elseif ($quoteState === 'Delhi' || $quoteCity === 'Delhi') {
    $quoteState = 'India';
}

// "Patna, Bihar" — or just whichever half is known, with no dangling comma.
$quoteAddress = implode(', ', array_filter([$quoteCity, $quoteState]));
?>
<section class="container-fluid">
  <div class="form-containers">
    <div class="form-header-red text-center mb-4 d-flex align-items-center justify-content-center flex-wrap">
      <div class="text-start text-white">
        <div class="fw-bold pb-3" style="font-size: 22px;">Get Your Free Moving Cost Estimate<?= $quoteCity === '' ? '' : ' from ' . html_escape($quoteCity) ?></div>
      </div>
    </div>
  </div>
  <div class="form-container">
    <form method="post" id="qteformservice" onsubmit="return false">
      <div class="row g-3 form-input p-3">
        <div class="form-group col-12 col-md-6 col-lg-4">
          <label for="name" class="form-label required"><i class="fa fa-user"></i> Name</label>
          <input name="name" type="text" placeholder="Enter your name" class="form-control">
        </div>
        <div class="form-group col-12 col-md-6 col-lg-4">
          <label for="phone" class="form-label required"><i class="fa fa-phone"></i> Phone</label>
          <input type="text" name="phone" placeholder="Phone No." class="form-control">
        </div>
        <!-- <div class="form-group col-12 col-md-6 col-lg-4">
          <label for="email" class="form-label"><i class="fa fa-envelope"></i> Email</label>
          <input name="email" type="email" placeholder="Enter your email" class="form-control">
        </div> -->
        <div class="form-group col-12 col-md-6 col-lg-4">
          <label for="mfrom" class="form-label"><i class="fa fa-map-marker-alt"></i> Moving From</label>
          <input type="text" id="mf_input" placeholder="Moving From" class="form-control" autocomplete="off"
            >
          <div id="mf_suggestions" class="list-group" style="display:none;">
          </div>
          <input type="hidden" name="mfcity" value="<?= html_escape($quoteCity) ?>" id="mfcity">
          <input type="hidden" name="mfstate" value="<?= html_escape($quoteState) ?>" id="mfstate">
          <input type="hidden" name="mf_address" value="<?= html_escape($quoteAddress) ?>" id="mf_address">
        </div>
        <div class="form-group col-12 col-md-6 col-lg-4">
          <label for="mto" class="form-label"><i class="fa fa-location-dot"></i> Moving To</label>
          <input type="text" id="mt_input" placeholder="Moving To" class="form-control" autocomplete="off">
          <div id="mt_suggestions" class="list-group" style="display:none;">
          </div>
          <input type="hidden" name="mtcity" id="mtcity">
          <input type="hidden" name="mtstate" id="mtstate">
          <input type="hidden" name="mt_address" id="mt_address">
        </div>
        <div class="col-12 col-md-6 col-lg-4">
          <button type="submit" id="submitbtnservice" class="btn btn-primary btn-submit mt-4">
            <i class="fa fa-paper-plane"></i> Submit
          </button>
        </div>
        <div id="resultservice"></div>

      </div>
    </form>
  </div>
</section>

<script type="text/javascript">
  $(function () {
    $('#submitbtnservice').click(function () {
      var $btn = $(this);
      $.ajax({
        type: "POST",
        url: "<?php echo site_url('contacts/booking') ?>",
        data: $("#qteformservice").serialize(),
        beforeSend: function () {
          $btn.prop('disabled', true);
          $('#resultservice').html('<p style="color:red">Please wait...</p>');
        },
        success: function (res) {
// console.log(res);
          if (res == '1') {

            $('#resultservice').html(
              '<div class="alert alert-success">' +
              Success+
              '</div>'
            );

            $("#qteformservice").trigger('reset');

          } else if (res == '0') {

            $('#resultservice').html(
              '<div class="alert alert-success">' +
              Error+
              '</div>'
            );

            $("#qteformservice").trigger('reset');

          } else {

            $('#resultservice').html(
              
              res
            );
          }
        },
        complete: function () {
          $btn.prop('disabled', false);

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
    // console.log("called");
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
    // console.log(place);
    // console.log(prefix);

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
  initAutocomplete('mf');
  initAutocomplete('mt');
</script>
<style>
  .form-group {
    position: relative;
  }

  #mf_suggestions,
  #mt_suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    z-index: 999999;
    background: #fff;
  }

  .form-container,
  .form-containers {
    overflow: visible !important;
  }

  /* Suggestion Items */
  #mf_suggestions .list-group-item,
  #mt_suggestions .list-group-item {
    border: 0;
    border-bottom: 1px solid var(--bs-border-color-translucent);

    padding: 0.85rem 1rem;

    cursor: pointer;
    transition: all .15s ease-in-out;

    white-space: normal;
    word-break: break-word;
  }

  /* Remove last border */
  #mf_suggestions .list-group-item:last-child,
  #mt_suggestions .list-group-item:last-child {
    border-bottom: 0;
  }

  /* Hover */
  #mf_suggestions .list-group-item:hover,
  #mt_suggestions .list-group-item:hover {
    background-color: var(--bs-primary-bg-subtle);
  }

  /* Active */
  #mf_suggestions .list-group-item:active,
  #mt_suggestions .list-group-item:active {
    background-color: var(--bs-primary);
    color: #fff;
  }

  /* Mobile */
  @media (max-width: 767px) {

    #mf_suggestions,
    #mt_suggestions {
      max-height: 220px;
    }

    #mf_suggestions .list-group-item,
    #mt_suggestions .list-group-item {
      font-size: 14px;
      padding: 12px 14px;
    }
  }
</style>