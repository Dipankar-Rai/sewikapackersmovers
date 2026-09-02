<?php
/**
 * Homepage body.
 *
 * The hero above this is template/views/slider.php, and the closing call to
 * action plus the footer are in template/views/footer.php — both rendered by
 * Template::layout1().
 *
 * Section order:
 *   1. Trust strip        4. Why choose us      7. FAQ
 *   2. How it works       5. By the numbers
 *   3. Services           6. What customers say
 *
 * All styling lives in assets/css/sewika.css. Prefer a Bootstrap utility here
 * over adding new CSS.
 */
?>

<!-- 1. Trust strip ------------------------------------------------------- -->
<div class="sw-trust">
  <div class="container">
    <div class="row row-cols-2 row-cols-lg-4 g-0">

      <div class="col">
        <div class="sw-trust-item">
          <i class="fas fa-certificate"></i>
          <div><strong>IBA Approved</strong><span>Recognised carrier</span></div>
        </div>
      </div>

      <div class="col">
        <div class="sw-trust-item">
          <i class="fas fa-shield-halved"></i>
          <div><strong>Insured Transit</strong><span>Full goods cover</span></div>
        </div>
      </div>

      <div class="col">
        <div class="sw-trust-item">
          <i class="fas fa-headset"></i>
          <div><strong>Dedicated Support</strong><span>One point of contact</span></div>
        </div>
      </div>

      <div class="col">
        <div class="sw-trust-item">
          <i class="fas fa-users-gear"></i>
          <div><strong>Trained Crews</strong><span>In-house, not casual hire</span></div>
        </div>
      </div>

    </div>
  </div>
</div>


<!-- 2. How it works ------------------------------------------------------ -->
<section class="sw-section">
  <div class="container">

    <div class="text-center mb-5">
      <span class="sw-eyebrow mb-2">How it works</span>
      <h2>Five steps, start to finish</h2>
      <p class="sw-lead mx-auto">
        You will know what happens next at every stage. No vague timelines,
        no surprise charges on delivery day.
      </p>
    </div>

    <div class="row sw-process g-4">

      <div class="col-6 col-lg">
        <div class="sw-step sw-reveal">
          <div class="sw-step-badge">
            <i class="fas fa-clipboard-list"></i>
            <span class="sw-step-num">1</span>
          </div>
          <h3 class="h6">Share your details</h3>
          <p class="small sw-text-muted mb-0">Tell us what you are moving and where.</p>
        </div>
      </div>

      <div class="col-6 col-lg">
        <div class="sw-step sw-reveal">
          <div class="sw-step-badge">
            <i class="fas fa-calculator"></i>
            <span class="sw-step-num">2</span>
          </div>
          <h3 class="h6">Free survey &amp; quote</h3>
          <p class="small sw-text-muted mb-0">An itemised price, fixed in writing.</p>
        </div>
      </div>

      <div class="col-6 col-lg">
        <div class="sw-step sw-reveal">
          <div class="sw-step-badge">
            <i class="fas fa-box-open"></i>
            <span class="sw-step-num">3</span>
          </div>
          <h3 class="h6">Professional packing</h3>
          <p class="small sw-text-muted mb-0">Multi-layer materials, labelled cartons.</p>
        </div>
      </div>

      <div class="col-6 col-lg">
        <div class="sw-step sw-reveal">
          <div class="sw-step-badge">
            <i class="fas fa-truck-fast"></i>
            <span class="sw-step-num">4</span>
          </div>
          <h3 class="h6">Tracked transit</h3>
          <p class="small sw-text-muted mb-0">Follow your consignment the whole way.</p>
        </div>
      </div>

      <div class="col-6 col-lg">
        <div class="sw-step sw-reveal">
          <div class="sw-step-badge">
            <i class="fas fa-house-circle-check"></i>
            <span class="sw-step-num">5</span>
          </div>
          <h3 class="h6">Unpack &amp; arrange</h3>
          <p class="small sw-text-muted mb-0">Placed where you want it, debris cleared.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- 3. Services ---------------------------------------------------------- -->
<section class="sw-section sw-bg-soft">
  <div class="container">

    <div class="text-center mb-5">
      <span class="sw-eyebrow mb-2">What we move</span>
      <h2>Services built around your move</h2>
      <p class="sw-lead mx-auto">
        From a single bike to a full office floor — one team handles the packing,
        the paperwork and the delivery.
      </p>
    </div>

    <div class="row g-4">

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-house"></i></div>
          <h3>Household Shifting</h3>
          <p class="mb-3">Full home relocation, packed room by room and inventoried.</p>
          <a class="sw-link" href="<?= site_url('household-shifting') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-building"></i></div>
          <h3>Office Shifting</h3>
          <p class="mb-3">Planned around your downtime, usually over a weekend.</p>
          <a class="sw-link" href="<?= site_url('office-shifting') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-location-dot"></i></div>
          <h3>Local Shifting</h3>
          <p class="mb-3">Same-city moves, often completed within a single day.</p>
          <a class="sw-link" href="<?= site_url('local-shifting') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-road"></i></div>
          <h3>Domestic Shifting</h3>
          <p class="mb-3">Long-distance moves between cities and states.</p>
          <a class="sw-link" href="<?= site_url('domestic-shifting') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-earth-asia"></i></div>
          <h3>International Shifting</h3>
          <p class="mb-3">Door-to-door overseas moves with customs handled.</p>
          <a class="sw-link" href="<?= site_url('international-shifting') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-car-side"></i></div>
          <h3>Car Transportation</h3>
          <p class="mb-3">Enclosed and open carriers, insured door to door.</p>
          <a class="sw-link" href="<?= site_url('car-transportation-service') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-motorcycle"></i></div>
          <h3>Bike Transportation</h3>
          <p class="mb-3">Crated and strapped, protected against scratches.</p>
          <a class="sw-link" href="<?= site_url('bike-transportation-service') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="sw-card sw-reveal">
          <div class="sw-card-icon"><i class="fas fa-warehouse"></i></div>
          <h3>Warehouse &amp; Storage</h3>
          <p class="mb-3">Clean, guarded short and long-term storage.</p>
          <a class="sw-link" href="<?= site_url('warehouse-and-storage-services') ?>">
            Learn more <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- 4. Why choose us ----------------------------------------------------- -->
<section class="sw-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <div class="col-lg-6">
        <img src="<?= base_url('assets/images/about_1.webp') ?>"
             class="img-fluid rounded-4 shadow-sm"
             alt="Sewika crew packing household items into labelled cartons"
             width="978" height="652" loading="lazy">
      </div>

      <div class="col-lg-6">
        <span class="sw-eyebrow mb-2">Why Sewika</span>
        <h2 class="mb-3">The move goes right because the details do</h2>
        <p class="sw-lead mb-4">
          Most moving complaints come down to three things: a price that changed,
          a date that slipped, or damage nobody would own. We built our process
          around removing all three.
        </p>

        <ul class="sw-checks mb-4">
          <li><strong>A fixed, itemised quote.</strong> What we quote is what you pay.</li>
          <li><strong>Trained in-house crews.</strong> Not casual labour hired on the day.</li>
          <li><strong>Insured in transit.</strong> Full goods cover on every consignment.</li>
          <li><strong>One point of contact.</strong> The same coordinator start to finish.</li>
          <li><strong>Tracked delivery.</strong> Check where your consignment is, any time.</li>
        </ul>

        <a class="btn btn-primary btn-lg" href="<?= site_url('about') ?>">
          More about us <i class="fas fa-arrow-right ms-2"></i>
        </a>
      </div>

    </div>
  </div>
</section>


<!-- 5. By the numbers ---------------------------------------------------- -->
<section class="sw-stats sw-on-dark sw-section-tight">
  <div class="container">
    <div class="row row-cols-2 row-cols-lg-4 g-4">

      <div class="col">
        <div class="sw-stat">
          <div class="sw-stat-value">
            <span class="sw-count" data-count-to="12500">0</span><span class="sw-stat-suffix">+</span>
          </div>
          <div class="sw-stat-label">Families moved</div>
        </div>
      </div>

      <div class="col">
        <div class="sw-stat">
          <div class="sw-stat-value">
            <span class="sw-count" data-count-to="120">0</span><span class="sw-stat-suffix">+</span>
          </div>
          <div class="sw-stat-label">Cities served</div>
        </div>
      </div>

      <div class="col">
        <div class="sw-stat">
          <div class="sw-stat-value">
            <span class="sw-count" data-count-to="85">0</span><span class="sw-stat-suffix">+</span>
          </div>
          <div class="sw-stat-label">Vehicles owned</div>
        </div>
      </div>

      <div class="col">
        <div class="sw-stat">
          <div class="sw-stat-value">
            <span class="sw-count" data-count-to="21">0</span><span class="sw-stat-suffix">+</span>
          </div>
          <div class="sw-stat-label">Years in service</div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- 6. What customers say ------------------------------------------------
     Monogram avatars rather than stock portraits — the people are real
     placeholders for real reviews, and fake faces read as dishonest.        -->
<section class="sw-section">
  <div class="container">

    <div class="text-center mb-5">
      <span class="sw-eyebrow mb-2">Customer stories</span>
      <h2>What people say after the truck leaves</h2>
    </div>

    <div id="swReviews" class="carousel slide" data-bs-ride="false">
      <div class="carousel-inner pb-2">

        <div class="carousel-item active">
          <div class="row row-cols-1 row-cols-md-3 g-4">

            <div class="col">
              <div class="sw-review-card">
                <div class="sw-quote-mark">&ldquo;</div>
                <div class="sw-review-stars mb-2">★★★★★</div>
                <p>Everything arrived exactly as it left, down to the crockery.
                   The crew labelled every carton by room, which made unpacking painless.</p>
                <div class="d-flex align-items-center gap-3 mt-3">
                  <span class="sw-avatar">AS</span>
                  <div>
                    <div class="sw-review-name">Ananya Sharma</div>
                    <div class="sw-review-route">Kolkata → Pune</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="sw-review-card">
                <div class="sw-quote-mark">&ldquo;</div>
                <div class="sw-review-stars mb-2">★★★★★</div>
                <p>The quote did not move by a rupee. I had been warned about
                   hidden loading charges, and there were simply none.</p>
                <div class="d-flex align-items-center gap-3 mt-3">
                  <span class="sw-avatar sw-avatar-navy">RK</span>
                  <div>
                    <div class="sw-review-name">Rahul Kapoor</div>
                    <div class="sw-review-route">Delhi → Bengaluru</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="sw-review-card">
                <div class="sw-quote-mark">&ldquo;</div>
                <div class="sw-review-stars mb-2">★★★★☆</div>
                <p>Office move over a weekend and we were live on Monday morning.
                   Two monitors needed re-cabling, handled without fuss.</p>
                <div class="d-flex align-items-center gap-3 mt-3">
                  <span class="sw-avatar">MP</span>
                  <div>
                    <div class="sw-review-name">Meera Pillai</div>
                    <div class="sw-review-route">Chennai → Hyderabad</div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="carousel-item">
          <div class="row row-cols-1 row-cols-md-3 g-4">

            <div class="col">
              <div class="sw-review-card">
                <div class="sw-quote-mark">&ldquo;</div>
                <div class="sw-review-stars mb-2">★★★★★</div>
                <p>My bike was crated properly rather than just strapped to a rail.
                   It arrived without a single scratch.</p>
                <div class="d-flex align-items-center gap-3 mt-3">
                  <span class="sw-avatar sw-avatar-navy">DN</span>
                  <div>
                    <div class="sw-review-name">Devansh Nair</div>
                    <div class="sw-review-route">Mumbai → Jaipur</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="sw-review-card">
                <div class="sw-quote-mark">&ldquo;</div>
                <div class="sw-review-stars mb-2">★★★★★</div>
                <p>Same coordinator answered every call for three weeks. After
                   dealing with call centres, that alone was worth it.</p>
                <div class="d-flex align-items-center gap-3 mt-3">
                  <span class="sw-avatar">SG</span>
                  <div>
                    <div class="sw-review-name">Sneha Gupta</div>
                    <div class="sw-review-route">Lucknow → Ahmedabad</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="sw-review-card">
                <div class="sw-quote-mark">&ldquo;</div>
                <div class="sw-review-stars mb-2">★★★★☆</div>
                <p>Storage for six weeks between homes. Items came out clean and
                   dry, which was my main worry going in.</p>
                <div class="d-flex align-items-center gap-3 mt-3">
                  <span class="sw-avatar sw-avatar-navy">VR</span>
                  <div>
                    <div class="sw-review-name">Vikram Reddy</div>
                    <div class="sw-review-route">Bhopal → Indore</div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

      <div class="sw-carousel-nav d-flex justify-content-center gap-2 mt-4">
        <button class="btn btn-primary" type="button" data-bs-target="#swReviews" data-bs-slide="prev"
                aria-label="Previous reviews">
          <i class="fas fa-arrow-left"></i>
        </button>
        <button class="btn btn-primary" type="button" data-bs-target="#swReviews" data-bs-slide="next"
                aria-label="Next reviews">
          <i class="fas fa-arrow-right"></i>
        </button>
      </div>

    </div>
  </div>
</section>


<!-- 7. FAQ --------------------------------------------------------------- -->
<section class="sw-section sw-bg-soft">
  <div class="container">
    <div class="row g-5">

      <div class="col-lg-4">
        <span class="sw-eyebrow mb-2">Questions</span>
        <h2 class="mb-3">Before you book</h2>
        <p class="sw-lead">
          Still unsure about something? Call us on
          <a href="<?= $phonehtml ?>">+91 <?= $phone ?></a> — you will reach a
          coordinator, not a queue.
        </p>
      </div>

      <div class="col-lg-8">
        <div class="accordion sw-faq" id="swFaq">

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse"
                      data-bs-target="#swFaq1" aria-expanded="true">
                How far in advance should I book?
              </button>
            </h3>
            <div id="swFaq1" class="accordion-collapse collapse show" data-bs-parent="#swFaq">
              <div class="accordion-body">
                Seven to ten days is comfortable for a local move and two weeks for
                a long-distance one. We do take same-week bookings when a vehicle
                is free, so it is always worth asking.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#swFaq2" aria-expanded="false">
                Do you supply the packing materials?
              </button>
            </h3>
            <div id="swFaq2" class="accordion-collapse collapse" data-bs-parent="#swFaq">
              <div class="accordion-body">
                Yes, and the cost is already in your quote. That covers cartons,
                bubble wrap, stretch film, corrugated sheets and tape. Fragile
                items get multi-layer wrapping as standard.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#swFaq3" aria-expanded="false">
                What happens if something is damaged?
              </button>
            </h3>
            <div id="swFaq3" class="accordion-collapse collapse" data-bs-parent="#swFaq">
              <div class="accordion-body">
                Every consignment can be covered by goods-in-transit insurance.
                Raise a claim with photographs within 48 hours of delivery and your
                coordinator will process it with the insurer directly.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#swFaq4" aria-expanded="false">
                Are there any hidden charges?
              </button>
            </h3>
            <div id="swFaq4" class="accordion-collapse collapse" data-bs-parent="#swFaq">
              <div class="accordion-body">
                No. Your quote is itemised and fixed, including labour, materials,
                transport and tolls. The only thing that changes the price is a
                change you ask for — extra items or a different date.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#swFaq5" aria-expanded="false">
                How do I know where my consignment is?
              </button>
            </h3>
            <div id="swFaq5" class="accordion-collapse collapse" data-bs-parent="#swFaq">
              <div class="accordion-body">
                You get a dedicated move coordinator on the day the vehicle is loaded.
                Call or WhatsApp them any time for the current location and the
                expected delivery date — you will not be passed around a call centre.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#swFaq6" aria-expanded="false">
                Do you move cars and bikes too?
              </button>
            </h3>
            <div id="swFaq6" class="accordion-collapse collapse" data-bs-parent="#swFaq">
              <div class="accordion-body">
                We do, either alongside your household goods or on their own.
                Vehicles travel on dedicated carriers rather than being driven,
                so no kilometres are added.
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
