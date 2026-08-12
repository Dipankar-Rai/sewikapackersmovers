<?php
/**
 * Homepage hero — rendered by Template::layout1() only.
 *
 * Two columns: the story and trust signals on the left, the quote form on the
 * right. The form posts to the existing contacts/booking endpoint; the field
 * names below match exactly what Contacts_mdl::bookings() reads, so no
 * controller or model change is needed.
 */
?>
<section class="sw-hero sw-on-dark">
  <div class="container sw-section">
    <div class="row align-items-center g-5">

      <!-- Left: headline, proof, actions -->
      <div class="col-lg-6">
        <span class="sw-eyebrow mb-3">Packers and Movers</span>

        <h1 class="mb-3">
          Moving made simple,<br>
          <span class="sw-text-accent">handled end to end.</span>
        </h1>

        <p class="sw-lead mb-4">
          Professional packing, insured transit and on-time delivery for homes,
          offices and vehicles — across India. One team, one price, no surprises.
        </p>

        <div class="d-flex flex-wrap gap-2 mb-4">
          <span class="sw-chip"><i class="fas fa-shield-halved"></i> Insured transit</span>
          <span class="sw-chip"><i class="fas fa-indian-rupee-sign"></i> No hidden charges</span>
          <span class="sw-chip"><i class="fas fa-clock"></i> On-time delivery</span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
          <a class="btn btn-accent btn-lg" href="#qteModal" data-bs-toggle="modal">
            Get a Free Quote
          </a>
          <a class="btn btn-outline-light-brand btn-lg" href="<?= $phonehtml ?>">
            <i class="fas fa-phone-alt me-2"></i>+91 <?= $phone ?>
          </a>
        </div>

        <!-- Social proof. Monogram avatars, not stock photos of strangers. -->
        <div class="d-flex align-items-center gap-3">
          <div class="sw-avatars">
            <span class="sw-avatar">AS</span>
            <span class="sw-avatar sw-avatar-navy">RK</span>
            <span class="sw-avatar">MP</span>
            <span class="sw-avatar sw-avatar-navy">DN</span>
          </div>
          <div>
            <strong class="d-block text-white">12,000+ families moved</strong>
            <span class="small text-white-50">
              <span class="text-warning">★★★★★</span> rated <?= $ratingValue ?>/5
            </span>
          </div>
        </div>
      </div>

      <!-- Right: quote form -->
      <div class="col-lg-5 offset-lg-1">
        <div class="sw-quote-card">

          <div class="sw-quote-card-head d-flex align-items-center justify-content-between">
            <h3>Get your moving cost</h3>
            <i class="fas fa-truck-fast fs-4"></i>
          </div>

          <form class="p-4" id="sw-quote-form" data-sw-quote-form
                data-action="<?= site_url('contacts/booking') ?>" novalidate>

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label" for="sw-q-name">Your name</label>
                <input type="text" class="form-control" id="sw-q-name" name="name"
                       placeholder="Full name" required>
              </div>

              <div class="col-12">
                <label class="form-label" for="sw-q-phone">Mobile number</label>
                <input type="tel" class="form-control" id="sw-q-phone" name="phone"
                       placeholder="10-digit mobile number"
                       inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required>
              </div>

              <div class="col-sm-6">
                <label class="form-label" for="sw-q-from">Moving from</label>
                <input type="text" class="form-control" id="sw-q-from" name="mf1city"
                       placeholder="City">
              </div>

              <div class="col-sm-6">
                <label class="form-label" for="sw-q-to">Moving to</label>
                <input type="text" class="form-control" id="sw-q-to" name="mt1city"
                       placeholder="City">
              </div>

              <div class="col-12">
                <label class="form-label" for="sw-q-msg">What are you moving?</label>
                <textarea class="form-control" id="sw-q-msg" name="message" rows="2"
                          placeholder="e.g. 2 BHK household items"></textarea>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-accent w-100 btn-lg">
                  Get My Quote
                </button>
              </div>
            </div>

            <div id="sw-quote-result" class="mt-3" data-sw-quote-result></div>

            <p class="small text-center sw-text-muted mb-0 mt-3">
              <i class="fas fa-lock me-1"></i>Your details stay private. No spam calls.
            </p>
          </form>

        </div>
      </div>

    </div>
  </div>
</section>
