<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1>Reviews</h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li>Reviews</li>
    </ul>
  </div>
</section>
<main class="main">
    <div class="our-service-page feature-content-section">
        <div ng-app="reviewsApp" ng-controller="reviewsctrl">
            <?php $this->load->view('reviews/reviewmodal') ?>
            <div class="container">
                <div class="row mb-4">
                    <div class="col-12 text-center">
                        <h2 class="section-title">Customer Reviews</h2>
                        <p class="section-subtitle">What our clients say about us</p>
                    </div>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-md-8 text-center mb-4">
                        <button type="button" class="btn write-review-btn" data-bs-toggle="modal" data-bs-target="#rvwmdl">
                            <i class="fas fa-pen me-2"></i>Share Your Experience
                        </button>
                    </div>
                </div>
                <div class="reviews-carousel-container">
                    <div class="reviews-track" id="reviewsTrack">
                        <?php
                        if ($reviews->num_rows() == 0) {
                            echo '<div class="col-12 text-center no-reviews-container">';
                            echo '<div class="no-reviews-card">';
                            echo '<i class="far fa-comment-dots no-reviews-icon"></i>';
                            echo '<h4 class="no-reviews-title">No Reviews Yet</h4>';
                            echo '<p class="no-reviews-text">Be the first to share your experience!</p>';
                            echo '</div>';
                            echo '</div>';
                        } else {
                            foreach ($reviews->result() as $r) {
                                $pdate = explode(" ", $r->posted_date)[0];
                                $size = strlen(explode("@", $r->email)[0]) - 4;
                                $lem = substr($r->email, -12);
                                $fem = substr($r->email, 0, 4);
                                $st = str_repeat("*", $size);
                                $em = $fem . $st . $lem;
                        ?>
                        <div class="review-slide">
                            <div class="single-review" itemprop="review" itemscope itemtype="https://schema.org/Review">
                                <meta itemprop="name" content="<?= $r->r_title ?>" />
                                <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/LocalBusiness">
                                    <meta itemprop="name" content="<?= $company3 ?>" />
                                </div>
                                <div class="review-header">
                                    <?php if (@$r->r_img) { ?>
                                        <div class="review-icon">
                                            <img class="review-img" src="<?= base_url('assets/uploads/reviewimg/thumb/') . $r->r_img ?>" alt="<?= $r->name ?> review <?= $company3 ?>">
                                        </div>
                                    <?php } ?>
                                    <div class="review-meta">
                                        <p class="review-author">
                                            <span class="author-name" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                                <span itemprop="name"><?= $r->name ?></span>
                                            </span>
                                            <span class="review-date" itemprop="datePublished" content="<?= $pdate ?>"><?= date('M d, Y', strtotime($pdate)) ?></span>
                                        </p>
                                        <div class="review-rating">
                                            <?php for ($i = 0; $i < $r->stars; $i++) { ?>
                                                <i class="fas fa-star"></i>
                                            <?php } ?>
                                            <?php for ($i = $r->stars; $i < 5; $i++) { ?>
                                                <i class="far fa-star"></i>
                                            <?php } ?>
                                            <span class="rating-value" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                                                <span itemprop="ratingValue"><?= $r->stars ?></span>/5
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="review-body">
                                    <h4 class="review-title"><q itemprop="name"><?= $r->r_title ?></q></h4>
                                    <p class="review-text" itemprop="reviewBody"><?= $r->r_desc ?></p>
                                </div>
                                <div class="review-footer">
                                    <small class="review-email"><?= $em ?></small>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <div class="pagination-controls">
                            <button class="carousel-control prev-review" onclick="moveReviews(-1)">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="carousel-control next-review" onclick="moveReviews(1)">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


<script>
    // Auto-scrolling functionality
    document.addEventListener('DOMContentLoaded', function() {
        const track = document.getElementById('reviewsTrack');
        const slides = document.querySelectorAll('.review-slide');
        const slideCount = slides.length;
        let currentIndex = 0;
        const slidesToShow = window.innerWidth < 992 ? 1 : 2;
        let scrollInterval;
        
        // Function to start auto-scroll
        function startAutoScroll() {
            scrollInterval = setInterval(() => {
                moveToNextSlide();
            }, 5000); // Exactly 3 seconds
        }
        
        // Function to move to next slide
        function moveToNextSlide() {
            currentIndex = (currentIndex + 1) % (slideCount - slidesToShow + 1);
            updateTrackPosition();
        }
        
        // Set initial position
        updateTrackPosition();
        
        // Start auto-scroll
        startAutoScroll();
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const newSlidesToShow = window.innerWidth < 992 ? 1 : 2;
            if (newSlidesToShow !== slidesToShow) {
                currentIndex = 0;
                updateTrackPosition();
            }
        });
        
        function updateTrackPosition() {
            const slideWidth = slides[0].offsetWidth + 20; // including gap
            const newPosition = -currentIndex * slideWidth;
            track.style.transform = `translateX(${newPosition}px)`;
        }
    });
    
    // Manual navigation
    function moveReviews(direction) {
        const track = document.getElementById('reviewsTrack');
        const slides = document.querySelectorAll('.review-slide');
        const slideCount = slides.length;
        const slidesToShow = window.innerWidth < 992 ? 1 : 2;
        
        let currentIndex = Math.abs(parseInt(track.style.transform.split('translateX(')[1] || 0) / (slides[0].offsetWidth + 20));
        
        currentIndex += direction;
        
        // Boundary checks
        if (currentIndex < 0) {
            currentIndex = 0;
        } else if (currentIndex > slideCount - slidesToShow) {
            currentIndex = slideCount - slidesToShow;
        }
        
        const newPosition = -currentIndex * (slides[0].offsetWidth + 20);
        track.style.transform = `translateX(${newPosition}px)`;
    }
</script>