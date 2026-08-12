<?php
$this->load->database();
$this->load->helper('text');
$st = strtolower(str_replace(" ", "-", $state));
$this->load->helper('text');
include 'city_content.php';
include 'seo_content.php';
$ctlink = strtolower(str_replace(" ", "-", $city));
if (file_exists("./application/modules/packers_movers/views/data/$st.php")) {
    include "data/$st.php";
} else {
    redirect("error?Invalid+Request");
}
foreach ($cities as $ct) {
    if (@$ct['nm'] == $city) {
        $lat = $ct['lat'];
        $lon = $ct['lon'];
        $state_code = $ct['sc'];
        break;
    }
} ?>
<section class="page-title">
    <div class="auto-container">
        <h1>Best Packers and Movers in <?= $city ?></h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= site_url('') ?>">Home</a></li>
            <li><a href="<?= site_url('our-location') ?>">Branch</a></li>
            <li><?= $state ?></li>
            <li><?= $city ?></li>
        </ul>
    </div>
</section>
<style>
    .page-title {
        background-image: url('<?= base_url('assets/images/gallery/vpbread.webp'); ?>');
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat
    }

    @media (max-width:576px) {
        .page-title {
            background-image: url('<?= base_url('assets/images/gallery/vpmobile.jpg'); ?>')
        }
    }
</style>
<?php $this->load->view('contacts/quoteform.php'); ?>
<?php $imgPath = base_url("assets/images/unloading.jpg"); ?>
<section class="padding pt-xs-30">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-lg-8">
                <?= $htmlcontent ?>
            </div>
            <div class="col-lg-4 text-center">
                <?php
                $cityImage = "assets/images/cities/" . strtolower(str_replace(' ', '-', $city)) . ".jpg";
                ?>
                <?php if (file_exists($cityImage)): ?>
                    <img src="<?= base_url($cityImage) ?>" alt="<?= $city ?> packers and movers" loading="lazy"
                        class="img-fluid rounded shadow">
                <?php else: ?>
                    <img src="<?= base_url('assets/images/gallery/viewimage.jpg') ?>"
                        alt="packers and movers in <?= $city ?>" loading="lazy" class="img-fluid rounded shadow">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php $this->load->view('home/coinflip.php'); ?>
<div class="container mt-4" itemscope itemtype="https://schema.org/LocalBusiness">
    <meta itemprop="name" content="VP Max Packers and Movers" />
    <meta itemprop="url" content="https://vpmaxpackersandmovers.com/" />
    <div class="row align-items-center gx-4 gy-4">
        <div class="col-lg-8 col-md-7">
            <?php include('map.php') ?>
        </div>
        <div class="col-lg-4 col-md-5">
            <div class="address-card-gw">
                <span class="address-title">
                    <i class="fa-solid fa-location-dot"></i>Address
                </span>
                <div class="address-item" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                    <i class="fa-solid fa-map-pin"></i>
                    <address itemprop="streetAddress"><?= $address ?></address>
                </div>
                <div class="address-item d-flex">
                    <i class="fa-solid fa-phone-volume me-3"></i>
                    <p><a href="<?= $phonehtml ?>" itemprop="telephone">+91 <?= $phone ?></a></p>
                </div>
                <div class="address-item d-flex">
                    <i class="fa-solid fa-envelope me-3"></i>
                    <p>
                        <a href="<?= $mailhtml ?>" itemprop="email"><?= $mail ?></a>
                    </p>
                </div>
                <a href="tel:<?= $phone ?>" class="btn btn-danger w-100 mt-3">
                    <i class="fa-solid fa-phone me-2"></i> Call Now
                </a>
            </div>
        </div>
    </div>
    <div class="container my-5">
        <h2 class="mb-5 text-center fw-bold text-danger">Our Moving Process and Testimonials 🎥</h2>
        <div class="video-slider">
            <div class="slider-track">
                <div class="video-item">
                    <div class="video-box">
                        <div itemscope itemtype="https://schema.org/VideoObject">
                            <meta itemprop="name"
                                content="Looking for safe and reliable car transportation services in Indore">
                            <meta itemprop="description"
                                content="Watch real customer reviews and moving experiences with VP Max Packers and Movers in <?= $city ?>.">
                            <meta itemprop="thumbnailUrl"
                                content="https://img.youtube.com/vi/iBs3nkqpxMk/maxresdefault.jpg">
                            <meta itemprop="uploadDate" content="2026-05-18T10:00:00+05:30">
                            <meta itemprop="contentUrl" content="https://www.youtube.com/watch?v=iBs3nkqpxMk">
                            <meta itemprop="embedUrl" content="https://www.youtube.com/embed/iBs3nkqpxMk">
                            <iframe src="https://www.youtube.com/embed/iBs3nkqpxMk?si=WPdVcMKIw452W1Wq"
                                title="Looking for safe and reliable car transportation services in Indore"
                                loading="lazy" allowfullscreen> </iframe>
                        </div>
                    </div>
                </div>
                <div class="video-item">
                    <div class="video-box">
                        <div itemscope itemtype="https://schema.org/VideoObject">
                            <meta itemprop="name"
                                content="Packers and Movers in <?= $city ?> - VP Max Packers and Movers">
                            <meta itemprop="description"
                                content="VP Max Packers and Movers offers safe, reliable, and affordable home shifting and relocation services in <?= $city ?>.">
                            <meta itemprop="thumbnailUrl"
                                content="https://img.youtube.com/vi/9PGpNu1gs3M/maxresdefault.jpg">
                            <meta itemprop="uploadDate" content="2023-02-13T13:23:00+05:30">
                            <meta itemprop="contentUrl" content="https://www.youtube.com/watch?v=9PGpNu1gs3M">
                            <meta itemprop="embedUrl" content="https://www.youtube.com/embed/9PGpNu1gs3M">
                            <iframe src="https://www.youtube.com/embed/9PGpNu1gs3M?si=dVLTfJm6lwcOxMf_"
                                title="13 February 2023 - VP Max Packers and Movers" loading="lazy" allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>
                <div class="video-item">
                    <div class="video-box">
                        <div itemscope itemtype="https://schema.org/VideoObject">
                            <meta itemprop="name" content="Looking for Trusted Packers and Movers in <?= $city ?>">
                            <meta itemprop="description"
                                content="VP Max Packers and Movers offers safe, reliable, and affordable home shifting and relocation services in <?= $city ?>.">
                            <meta itemprop="thumbnailUrl"
                                content="https://img.youtube.com/vi/G6D60xzSkKM/maxresdefault.jpg">
                            <meta itemprop="uploadDate" content="2026-05-18T13:23:00+05:30">
                            <meta itemprop="contentUrl" content="https://youtube.com/shorts/G6D60xzSkKM">
                            <meta itemprop="embedUrl" content="https://www.youtube.com/embed/G6D60xzSkKM">
                            <iframe src="https://www.youtube.com/embed/G6D60xzSkKM"
                                title="Looking for Trusted Packers and Movers in Indore" loading="lazy" allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .video-slider {
            overflow: hidden;
            width: 100%;
            padding-bottom: 10px
        }

        .slider-track {
            display: flex;
            gap: 20px;
            width: max-content;
            animation: scroll 5s linear infinite
        }

        .video-item {
            flex: 0 0 auto
        }

        .video-box iframe {
            width: 300px;
            height: 400px;
            border: none;
            border-radius: 12px;
            display: block
        }

        @keyframes scroll {
            0% {
                transform: translateX(0)
            }

            100% {
                transform: translateX(-30%)
            }
        }

        @media(max-width:768px) {
            .video-box iframe {
                width: 250px;
                height: 350px
            }
        }
    </style>
    <script>
        const track = document.querySelector('.slider-track'); track.addEventListener('mouseenter', () => { track.style.animationPlayState = 'paused' }); track.addEventListener('mouseleave', () => { track.style.animationPlayState = 'running' })
    </script>
    <div class=" container city-info">
        <?= $htmlcontent1 ?>
    </div>
    <?php $this->load->view('home/icons_img.php'); ?>
    <section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
        <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Professional Packing & Moving Services in <?= $city ?></h2>
                <p><strong>VP Max Packers and Movers</strong> provides packing and moving services in <?= $city ?>. They help people move homes, offices, furniture and vehicles. Their team is. Makes sure everything is moved safely and on time. They use packing materials and handle things carefully when loading, moving and unloading.</p>
            <p>The company wants to make sure customers are happy and that nothing gets damaged during the move. VP Max Packers and Movers offers secure moving services whether you are moving locally or to another city. They provide help at every step to make the move easy. VP Max Movers helps with every part of the move.</p>
            </div>
            <div class="col-lg-6">
                <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
                    <iframe
                        src="https://www.youtube.com/embed/G6D60xzSkKM?rel=0"
                        title="VP Max Packers and Movers Packing & Moving Services"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <section class="company-details-wrap py-5">
        <div class="container">
            <div class="row mb-4 text-center text-md-start">
                <div class="col-12">
                    <div class="d-inline-flex align-items-center gap-2 mb-2">
                        <span style="width: 8px; height: 8px;" class="bg-danger rounded-circle d-inline-block"></span>
                        <span class="text-uppercase text-danger fw-bold small"
                            style="letter-spacing: 1px; font-size: 0.72rem;">Official Credentials</span>
                    </div>
                    <h2 class="fw-bold text-dark mb-1 fs-3">Company Details</h2>
                    <p class="text-muted mb-0 small">Verified registration data, certificates and compliance details for
                        VP Max.</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-4">
                    <div
                        class="card h-100 border-0 border-start border-danger border-4 shadow-sm p-3 bg-white hover-card">
                        <span class="text-uppercase text-muted fw-bold mb-1 d-block"
                            style="letter-spacing: 0.8px; font-size: 0.70rem;">GST NO</span>
                        <p class="fw-bold text-dark mb-0 fs-6">23JINPP1499G1ZN</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div
                        class="card h-100 border-0 border-start border-danger border-4 shadow-sm p-3 bg-white hover-card">
                        <span class="text-uppercase text-muted fw-bold mb-1 d-block"
                            style="letter-spacing: 0.8px; font-size: 0.70rem;">PAN CARD</span>
                        <p class="fw-bold text-dark mb-0 fs-6">UNPP1499G</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div
                        class="card h-100 border-0 border-start border-danger border-4 shadow-sm p-3 bg-white hover-card">
                        <span class="text-uppercase text-muted fw-bold mb-1 d-block"
                            style="letter-spacing: 0.8px; font-size: 0.70rem;">MSME REGISTRATION</span>
                        <p class="fw-bold text-dark mb-0 fs-6">UDYAM-MP-23-0231128</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div
                        class="card h-100 border-0 border-start border-danger border-4 shadow-sm p-3 bg-white hover-card">
                        <span class="text-uppercase text-muted fw-bold mb-1 d-block"
                            style="letter-spacing: 0.8px; font-size: 0.70rem;">ISO CERTIFICATION</span>
                        <p class="fw-bold text-dark mb-0 fs-6">ISO 9001:2015 | E21421615228</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div
                        class="card h-100 border-0 border-start border-danger border-4 shadow-sm p-3 bg-white hover-card">
                        <span class="text-uppercase text-muted fw-bold mb-1 d-block"
                            style="letter-spacing: 0.8px; font-size: 0.70rem;">IBA STATUS</span>
                        <p class="fw-bold text-dark mb-0 fs-6">IBA APPROVED COMPANY</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div
                        class="card h-100 border-0 border-start border-danger border-4 shadow-sm p-3 bg-white hover-card">
                        <span class="text-uppercase text-muted fw-bold mb-1 d-block"
                            style="letter-spacing: 0.8px; font-size: 0.70rem;">INSURANCE</span>
                        <p class="fw-bold text-dark mb-0 fs-6">@3% On Declaration Value</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="movex-process-section">
        <div class="movex-container">
            <div class="movex-intro-block">
                <div class="movex-main-heading">
                    <span class="movex-accent-text">Our Process</span> for <?= $city ?>
                </div>
                <div class="movex-description-text">
                    We follow a streamlined, efficient, and professional process for your safe move in <?= $city ?> and
                    surrounding areas.
                </div>
            </div>
            <div class="movex-steps-wrapper">
                <div class="movex-step-item">
                    <div class="movex-step-visual">
                        <div class="movex-icon-holder">
                            <img src="<?= base_url() ?>assets/images/packingg.png" alt="Packing" loading="lazy">
                        </div>
                        <div class="movex-step-index">01</div>
                    </div>
                    <div class="movex-step-details">
                        <div class="movex-step-heading">Professional Packing</div>
                        <div class="movex-step-content">Our <?= $city ?> team uses high-quality materials to ensure your
                            items are packed securely for transport.</div>
                        <div class="movex-step-tag">Materials optimized for <?= $city ?> climate</div>
                    </div>
                    <div class="movex-step-link"></div>
                </div>
                <div class="movex-step-item">
                    <div class="movex-step-visual">
                        <div class="movex-icon-holder">
                            <img src="<?= base_url() ?>assets/images/loadingg.png" alt="Loading" loading="lazy">
                        </div>
                        <div class="movex-step-index">02</div>
                    </div>
                    <div class="movex-step-details">
                        <div class="movex-step-heading">Secure Loading</div>
                        <div class="movex-step-content">Careful and organized loading to prevent any damage during
                            transportation through <?= $city ?> streets.</div>
                        <div class="movex-step-tag">Specialized equipment for <?= $city ?> properties</div>
                    </div>
                    <div class="movex-step-link"></div>
                </div>
                <div class="movex-step-item">
                    <div class="movex-step-visual">
                        <div class="movex-icon-holder">
                            <img src="<?= base_url() ?>assets/images/transportationss.png" alt="Transportation"
                                loading="lazy">
                        </div>
                        <div class="movex-step-index">03</div>
                    </div>
                    <div class="movex-step-details">
                        <div class="movex-step-heading">Safe Transportation</div>
                        <div class="movex-step-content">Fast and secure transportation across <?= $city ?> or states,
                            ensuring complete safety of your belongings.</div>
                        <div class="movex-step-tag">Real-time tracking for <?= $city ?> routes</div>
                    </div>
                    <div class="movex-step-link"></div>
                </div>
                <div class="movex-step-item">
                    <div class="movex-step-visual">
                        <div class="movex-icon-holder">
                            <img src="<?= base_url() ?>assets/images/deliveryy.png" alt="Delivery" loading="lazy">
                        </div>
                        <div class="movex-step-index">04</div>
                    </div>
                    <div class="movex-step-details">
                        <div class="movex-step-heading">Careful Delivery</div>
                        <div class="movex-step-content">Careful unloading and proper placement of your belongings at
                            your
                            <?= $city ?> destination.
                        </div>
                        <div class="movex-step-tag">Flexible scheduling for <?= $city ?> residents</div>
                    </div>
                </div>
            </div>
        </div>
        <div class=" container city-info">
            <?= $htmlcontent2 ?>
        </div>
        <div class="container my-2 city-info">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <?= $htmlcontent3 ?>
                </div>
                <div class="col-lg-6">
                    <?= $htmlcontent4 ?>
                </div>
            </div>
        </div>
        <section id="review" class="city-review mt-5" itemscope itemtype="https://schema.org/LocalBusiness">

            <meta itemprop="name" content="Packers and Movers in <?= $city ?>">

            <div itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">

                <meta itemprop="ratingValue" content="4.8">
                <meta itemprop="reviewCount" content="247426">
                <meta itemprop="bestRating" content="5">
                <meta itemprop="worstRating" content="1">

            </div>

            <div class="container">
                <h3>Customer Reviews & Ratings</h3>

                <div class="row">

                    <?php
                    $where['status'] = 1;
                    $where['stars'] = 5;
                    $reviews = $this->db->order_by('r_id', 'desc')->where($where)->get('reviews', 6);

                    if ($reviews->num_rows() == 0) {
                        echo "<p>No reviews available.</p>";
                    } else {

                        foreach ($reviews->result() as $r) {

                            $pdate = date('Y-m-d', strtotime($r->posted_date));

                            $size = explode("@", $r->email);
                            $size = strlen($size[0]) - 4;
                            $lem = substr($r->email, -12);
                            $fem = substr($r->email, 0, 4);

                            $st = '';
                            for ($i = 0; $i < $size; $i++) {
                                $st .= "*";
                            }

                            $em = $fem . $st . $lem;
                            ?>

                            <div class="col-sm-4 mb-4">

                                <div class="card h-100" itemprop="review" itemscope itemtype="https://schema.org/Review">

                                    <div class="card-body">

                                        <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/LocalBusiness">
                                            <meta itemprop="name" content="Packers and Movers in <?= $city ?>">
                                        </div>

                                        <div class="head mb-2">
                                            <q itemprop="name">
                                                <?= ucfirst($r->r_title) ?>
                                            </q>
                                        </div>

                                        <p itemprop="author" itemscope itemtype="https://schema.org/Person"
                                            style="padding:1.5px;color:#970000">

                                            <strong itemprop="name">
                                                <?= ucfirst($r->name) ?>
                                            </strong>

                                        </p>

                                        <div itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">

                                            <meta itemprop="bestRating" content="5">
                                            <meta itemprop="worstRating" content="1">

                                            <span class="fw-bold">
                                                <span itemprop="ratingValue">
                                                    <?= $r->stars ?>
                                                </span>/5
                                            </span>

                                        </div>

                                        <div class="mb-2">
                                            <?php for ($i = 1; $i <= $r->stars; $i++) { ?>
                                                <i class="text-warning fa fa-star"></i>
                                            <?php } ?>
                                        </div>

                                        <div class="text-dark" itemprop="reviewBody">

                                            <?= mb_strimwidth($r->r_desc, 0, 150, "..."); ?>

                                        </div>

                                        <meta itemprop="datePublished" content="<?= $pdate ?>">

                                        <div class="text-dark mt-2">

                                            <small style="color:#0d6efd">
                                                <?= $r->posted_date ?>
                                            </small>

                                            |

                                            <small>
                                                <?= $em ?>
                                            </small>

                                        </div>

                                    </div>
                                </div>

                            </div>

                            <?php
                        }
                    }
                    ?>

                </div>
            </div>
        </section>
        <div class="container city-info py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <?= $htmlcontent5 ?>
                </div>
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <img src="<?= base_url('assets/images/gallery/gallery3.webp'); ?>"
                        alt="VPmax Trucks For shifting in <?= $city; ?>" class="img-fluid rounded-5 shadow"
                        loading="lazy">
                </div>
            </div>
        </div>
        <?php $this->load->view('template/charges.php'); ?>
        <?php $this->load->view('about/homecertificate.php'); ?>
        <?php
        $faqs = [

            [
                'q' => "What is the cost of packers and movers in $city?",
                'a' => "There is no single fixed rate, honestly speaking. Every move is different. Some people have few items, some have a full house. Distance also matters. So we check the requirements first and then tell the price properly. At VP Max Packers and Movers in $city, we explain the cost instead of just giving a random number."
            ],
            [
                'q' => "How do you decide the shifting charges in $city?",
                'a' => "We look at practical things. How many items are there, how far the location is, whether the lift is working or not, which floor, what type of packing is needed. After checking all this, we calculate the charge. This avoids confusion later for customers in $city."
            ],
            [
                'q' => "Are packers and movers actually safe in $city?",
                'a' => "Yes, if the company works properly. Our team has been well-trained and has the proper experience. We take our time when packing, never in a rush. Goods are loaded properly and handled carefully. We don't treat customer items casually in $city."
            ],
            [
                'q' => "Do you give insurance for household items in $city?",
                'a' => "Yes, an insurance option is available. It covers goods during transport. The cost is small and depends on the value of items. We explain this clearly before starting the move in $city, so customers can decide."
            ],
            [
                'q' => "How long does delivery take in $city?",
                'a' => "Local shifting usually finishes the same day in $city. For moves outside of town, it varies by distance and sliding scale based on route(s). Some moves can be completed within 3-4 days and others may take longer depending on how far the move has to go. We don't give fake delivery promises."
            ],
            [
                'q' => "Which items will you not move in $city?",
                'a' => "We do not transport gas bottles, flammable materials like gasoline, chemicals, and/or cash or jewellery. These things are risky. Customers in $city are informed in advance."
            ],
            [
                'q' => "Do you do complete door-to-door shifting in $city?",
                'a' => "Yes, full service is provided in $city. Packing, loading, transport, unloading and unpacking if required. Customers do not need to arrange labour separately."
            ],
            [
                'q' => "Is same-day shifting possible in $city?",
                'a' => "For local shifting in $city, yes, sometimes it is possible. It depends on vehicle and staff availability. If it's urgent, better to call early so we can try to manage."
            ],
            [
                'q' => "When should I book packers and movers in $city?",
                'a' => "Earlier is always better. For local shifting in $city, a few days' notice is good. For long distance shifting, one week advance is safer. Last-minute bookings are also handled, but subject to availability."
            ],
            [
                'q' => "Will you pack everything or only breakable items in $city?",
                'a' => "Both options are available in $city. Some people want full packing, some want only fragile items packed. We do as per customer choice and budget."
            ],
            [
                'q' => "Do you help in unpacking after delivery in $city?",
                'a' => "Yes, unpacking support is provided if a customer asks for it in $city. We also help in basic placement of items, especially for families."
            ],
            [
                'q' => "Are there hidden charges in $city?",
                'a' => "No hidden charges in $city. Whatever is discussed before shifting is followed. If there is anything extra like stairs or special handling, it is informed clearly."
            ],
            [
                'q' => "What documents are needed for outside city shifting from $city?",
                'a' => "Usually ID proof and goods list is enough. If insurance is taken, insurance papers are also shared. Our team guides customers properly for moves from $city."
            ],
            [
                'q' => "Can I track my goods in $city?",
                'a' => "Yes, you will have a driver number or regular updates from our side in $city. Customers are not kept in the dark."
            ],
            [
                'q' => "What packing materials do you use in $city?",
                'a' => "We use bubble wrap, cartons, stretch film and proper packing material in $city. Quality packing is important, otherwise damage risk increases."
            ],
            [
                'q' => "What if something gets damaged in $city?",
                'a' => "Damage is rare, but if it happens in $city, we support the customer. If insurance is taken, we help with the claim process and documents."
            ],
            [
                'q' => "Do you also move office, car, or bike in $city?",
                'a' => "Yes, we handle office shifting, car transport and bike transport also in $city. Separate arrangements are done for these services."
            ],
            [
                'q' => "Do you provide storage or warehouse in $city?",
                'a' => "Yes, there is a storage facility in $city for both short-term and long-term use. It is safe and useful if there is delay in possession."
            ],
            [
                'q' => "Can you handle heavy items in $city?",
                'a' => "Yes, items like washing machines, AC, gym equipment, safes, and heavy furniture are handled by experienced staff using proper tools in $city."
            ],
            [
                'q' => "Why should I choose VP Max Packers and Movers in $city?",
                'a' => "Because we keep things simple in $city. We talk clearly, pack carefully, charge fairly and deliver on time. No overacting, no false promises. Just honest shifting work."
            ]

        ];
        ?>
        <section class="city-faq-info my-5">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="fs-3 fw-bold">FAQs</span>
                </div>

                <div class="row gx-4 gy-4">
                    <?php
                    $half = ceil(count($faqs) / 2);
                    $faqChunks = array_chunk($faqs, $half);
                    ?>

                    <?php foreach ($faqChunks as $colIndex => $faqGroup): ?>
                        <div class="col-lg-6 col-md-12">
                            <div class="accordion" id="faqAccordion<?= $colIndex ?>">
                                <?php foreach ($faqGroup as $i => $faq):
                                    $uniqueId = $colIndex . '-' . $i;
                                    ?>
                                    <div class="accordion-item mb-2">
                                        <p class="accordion-header" id="heading<?= $uniqueId ?>">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse<?= $uniqueId ?>" aria-expanded="false"
                                                aria-controls="collapse<?= $uniqueId ?>">
                                                <?= $faq['q'] ?>
                                            </button>
                                        </p>

                                        <div id="collapse<?= $uniqueId ?>" class="accordion-collapse collapse"
                                            aria-labelledby="heading<?= $uniqueId ?>"
                                            data-bs-parent="#faqAccordion<?= $colIndex ?>">
                                            <div class="accordion-body">
                                                <?= $faq['a'] ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                <?php foreach ($faqs as $index => $faq): ?> {
                                            "@type": "Question",
                                            "name": "<?= htmlspecialchars($faq['q'], ENT_QUOTES) ?>",
                                            "acceptedAnswer": {
                                                "@type": "Answer",
                                                "text": "<?= htmlspecialchars($faq['a'], ENT_QUOTES) ?>"
                                            }
                                        }
                                        <?= $index < count($faqs) - 1 ? ',' : '' ?>
                <?php endforeach; ?>
            ]
        }
    </script>
        <?php if (strtolower($city) == 'indore') { ?>
            <div>
                <?php include 'city_from_to_links.php'; ?>
            </div>
        <?php } ?>
        <div class="container my-2">
            <h4 class="fw-bold fs-3">Some of our Major Services Are:</h4>
            <p>Be it Packing or Moving across India, we VP Max Packers and Movers Services stand out for smooth and
                professional services all over India.</p>
            <ul class="order-list primary-color mt-3">
                <li><span class="service-list"><a
                            href="<?= site_url("international-service-in-$ctlink") ?>">International
                            Services in <?= $city ?></a></span></li>
                <li><span class="service-list"><a href="<?= site_url("car-transportation-in-$ctlink") ?>">Car
                            Transportation
                            Services in <?= $city ?></a></span></li>
                <li><span class="service-list"><a href="<?= site_url("bike-relocation-service-in-$ctlink") ?>">Bike
                            Relocation Services in <?= $city ?></a></span></li>
                <?php if (strtolower($state) == 'madhya pradesh' || strtolower($state) == 'bhopal' || strtolower($state) == 'chhattisgarh') { ?>
                    <li><span class="service-list"><a href="<?= site_url("iba-approved-packers-in-$ctlink") ?>">IBA Approved
                                Packers and in <?= $city ?></a></span></li>
                <?php } ?>
            </ul>
        </div>

        <div class="container gw-blog-keyword-wrap">
            <div class="row mt-2">
                <div class="col-md-6">
                    <section class="blog-section">
                        <header class="blog-section-header">
                            <h3 class="section-title">Must-Read Tips & Guides</h3>
                        </header>

                        <div class="row">
                            <?php
                            // Fetch recent blogs from the database
                            $this->db->order_by("b_id", "desc");
                            $query = $this->db->get('blog', 3); // Get the top 6 blogs
                            $count = 0;
                            foreach ($query->result() as $brows) {
                                $nm = str_replace("--", "-", urlencode(str_replace(" ", "-", str_replace(",", " ", $brows->title))));
                                $link = strtolower(site_url('blog/read/' . $nm . '/' . $brows->b_id));
                                $img = $brows->image ? base_url("assets/uploads/blog/$brows->image") : base_url('assets/img/logo.png');
                                ?>
                                <div class="col-lg-12 col-md-12 col-sm-12 mt-4 blog-post-item">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="post-image-container" style="position: relative; overflow: hidden;">
                                                <a href="<?= $link ?>" aria-label="Read more about <?= $brows->title ?>">
                                                    <img src="<?= $img ?>" alt="<?= $brows->title ?>"
                                                        class="img-fluid post-image" loading="lazy">
                                                </a>
                                                <div class="overlay">
                                                    <span class="view-count"><i class="fa-regular fa-eye"></i>
                                                        <?= $brows->views ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-12">
                                            <div class="post-content mt-3">
                                                <h4 class="post-title">
                                                    <a href="<?= $link ?>" class="text-decoration-none text-dark"
                                                        title="Read full article: <?= $brows->title ?>">
                                                        <?= $brows->title ?>
                                                    </a>
                                                </h4>
                                                <p class="post-excerpt">
                                                    <?= character_limiter(strip_tags($brows->description), 150) ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                $count++;
                                if ($count >= 6)
                                    break;
                            } ?>
                        </div>
                    </section>
                </div>
                <div class="col-md-6 keyword-section-gw">
                    <h5 class="keyword-title-gw">Relevant Keywords in <?= $city ?></h5>
                    <ul class="keyword-list-gw">
                        <li><span class="keyword-badge-gw">Packers and Movers <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Relocation Services <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Home Shifting <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Office Movers <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Local Packers and Movers <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Best Movers and Packers in <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Furniture Movers <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Household Shifting <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Moving Services <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Car Transport Services <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Packing and Unpacking Services <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw">Affordable Packers and Movers <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw"><?= $city ?> Moving Companies</span></li>
                        <li><span class="keyword-badge-gw">Reliable Packers and Movers <?= $city ?></span></li>
                        <li><span class="keyword-badge-gw"><?= $city ?> Relocation Experts</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <?php if (strtolower($city) == "indore" || strtolower($city) == "ujjain" || strtolower($city) == "dewas" || strtolower($city) == "sagar" || strtolower($city) == "jabalpur" || strtolower($city) == "pune" || strtolower($city) == "nagpur" || strtolower($city) == "wardha") {
            include 'localcities.php';
        } ?>
        <div class="col-lg-12">
            <?php
            //if (strtolower($city) == "pune") {
            //include 'city_from_to_links.php';
            //}
            ?>
        </div>
    </section>
    <style>
        .map-box-gw {
            width: 100%;
            height: 100%;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgb(0 0 0/.12)
        }

        .map-box-gw iframe {
            width: 100%;
            height: 100%;
            min-height: 450px;
            border: 0
        }

        .address-card-gw {
            background: #fff;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 12px 30px rgb(0 0 0/.08);
            display: flex;
            flex-direction: column;
            justify-content: center
        }

        .address-title {
            font-size: 20px;
            font-weight: 700;
            color: #211b20;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px
        }

        .address-title i,
        .address-item i {
            color: #c60000
        }

        .address-item {
            display: flex;
            gap: 12px;
            margin-bottom: 14px
        }

        .address-item i {
            font-size: 16px;
            margin-top: 3px
        }

        .address-item p {
            margin: 0;
            font-size: 14.5px;
            color: #333;
            line-height: 1.6
        }

        .address-item a {
            color: #000;
            font-weight: 600;
            text-decoration: none
        }

        .address-item a:hover {
            color: #c60000
        }

        .address-card-gw .btn-danger {
            background: #c60000;
            border: none;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px
        }

        @media(max-width:767px) {
            .map-box-gw iframe {
                min-height: 300px
            }

            .address-card-gw {
                padding: 18px
            }
        }
    </style>
    <?= $htmlcontent6 ?>