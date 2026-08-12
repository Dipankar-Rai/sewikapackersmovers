<?php
/**
 * "Get a Quote" modal — loaded once from template/views/navigation.php and
 * opened by any link with  href="#qteModal" data-bs-toggle="modal".
 *
 * The field names below are what Contacts_mdl::bookings() reads, so they must
 * not be renamed:
 *   name, phone, message
 *   mf1city / mf1state / mf1_address   (moving from)
 *   mt1city / mt1state / mt1_address   (moving to)
 *
 * Submitting and the address autocomplete are handled in assets/js/sewika.js.
 * The endpoints are passed as data attributes so no PHP is needed in that file.
 */
?>
<div class="modal fade" id="qteModal" tabindex="-1" aria-labelledby="qteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 overflow-hidden">

      <div class="sw-quote-card-head d-flex align-items-center justify-content-between">
        <h3 id="qteModalLabel">Get a free quote</h3>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <form id="quotemodal"
              data-sw-quote-form
              data-action="<?= site_url('contacts/booking') ?>"
              data-autocomplete-url="<?= site_url('places/autocomplete') ?>"
              data-place-details-url="<?= site_url('places/details') ?>"
              novalidate>

          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label" for="qm-name">Your name</label>
              <input type="text" class="form-control" id="qm-name" name="name"
                     placeholder="Full name" required>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="qm-phone">Mobile number</label>
              <input type="tel" class="form-control" id="qm-phone" name="phone"
                     placeholder="10-digit mobile number"
                     inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="mf1_input">Moving from</label>
              <div class="sw-autocomplete" data-sw-autocomplete="mf1">
                <input type="text" class="form-control" id="mf1_input"
                       placeholder="Start typing a city or address" autocomplete="off">
                <div class="sw-suggestions" id="mf1_suggestions"></div>
              </div>
              <input type="hidden" name="mf1city"    id="mf1city"    value="<?= $city ?? '' ?>">
              <input type="hidden" name="mf1state"   id="mf1state"   value="<?= $state ?? '' ?>">
              <input type="hidden" name="mf1_address" id="mf1_address">
            </div>

            <div class="col-md-6">
              <label class="form-label" for="mt1_input">Moving to</label>
              <div class="sw-autocomplete" data-sw-autocomplete="mt1">
                <input type="text" class="form-control" id="mt1_input"
                       placeholder="Start typing a city or address" autocomplete="off">
                <div class="sw-suggestions" id="mt1_suggestions"></div>
              </div>
              <input type="hidden" name="mt1city"    id="mt1city">
              <input type="hidden" name="mt1state"   id="mt1state">
              <input type="hidden" name="mt1_address" id="mt1_address">
            </div>

            <div class="col-12">
              <label class="form-label" for="qm-message">What are you moving?</label>
              <textarea class="form-control" id="qm-message" name="message" rows="3"
                        placeholder="e.g. 2 BHK household items, one car"></textarea>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-accent btn-lg flex-grow-1">
                Send my request
              </button>
              <button type="reset" class="btn btn-outline-secondary btn-lg">
                Clear
              </button>
            </div>

          </div>

          <div id="resultquotemodal" class="mt-3" data-sw-quote-result></div>

          <p class="small sw-text-muted text-center mb-0 mt-3">
            <i class="fas fa-lock me-1"></i>Your details stay private. We never sell your data.
          </p>
        </form>
      </div>

    </div>
  </div>
</div>
