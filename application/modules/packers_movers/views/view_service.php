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
        <h1>Packers and Movers in <?= $city ?></h1>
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
        background-image: url('<?= base_url('assets/images/stock/container-stack.webp'); ?>');
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat
    }

    @media (max-width:576px) {
        .page-title {
            background-image: url('<?= base_url('assets/images/project_1.webp'); ?>')
        }
    }
</style>
<?php $this->load->view('contacts/quoteform.php'); ?>
<?php $imgPath = base_url("assets/images/unloading.jpg"); ?>
<section class="padding pt-xs-30">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8">
                <?= $htmlcontent ?>
            </div>
            <div class="col-lg-4">
                <?php
                $cityImage = "assets/images/cities/" . strtolower(str_replace(' ', '-', $city)) . ".jpg";
                ?>
                <?php if (file_exists($cityImage)): ?>
                    <img src="<?= base_url($cityImage) ?>" alt="<?= $city ?> packers and movers" loading="lazy"
                        class="rounded shadow w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <img src="<?= base_url('assets/images/project_2.webp') ?>"
                        alt="packers and movers in <?= $city ?>" loading="lazy"
                        class="rounded shadow w-100 h-100 object-fit-cover">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<div class="container mt-4" itemscope itemtype="https://schema.org/LocalBusiness">
    <meta itemprop="name" content="<?= $company3 ?>" />
    <meta itemprop="url" content="<?= base_url() ?>" />
    <div class="row align-items-center gx-4 gy-4">
        <div class="col-lg-12">
            <?php include('map.php') ?>
        </div>
    </div>
    <div class=" container city-info">
        <?= $htmlcontent1 ?>
    </div>
    <?php $this->load->view('home/icons_img.php'); ?>
    <section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
        <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Professional Packing & Moving Services in <?= $city ?></h2>
                <p><span class="fw-bold">Sewika Packers and Movers</span> provides packing and moving services in <?= $city ?>. They help people move homes, offices, furniture and vehicles. Their team is. Makes sure everything is moved safely and on time. They use packing materials and handle things carefully when loading, moving and unloading.</p>
            <p>The company wants to make sure customers are happy and that nothing gets damaged during the move. Sewika Packers and Movers offers secure moving services whether you are moving locally or to another city. They provide help at every step to make the move easy. Sewika Movers helps with every part of the move.</p>
            </div>
            <div class="col-lg-6">
                <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
                    <img src="<?= base_url('assets/images/project_5.webp') ?>"
                        alt="Happy customers after a home move by Sewika Packers and Movers in <?= $city ?>"
                        style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>
        </div>
    </div>
    <section class="movex-process-section">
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
                <h4>Customer Reviews & Ratings</h4>

                <div class="row">

                    <?php
                    $where['status'] = 1;
                    $where['stars'] = 5;
                    $reviews = $this->db->order_by('r_id', 'desc')->where($where)->get('reviews', 6);

                    if ($reviews->num_rows() == 0) {
                        echo "<p>No reviews available.</p>";
                    } else {

                        $reviewIndex = 0;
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

                            // Monogram avatar from the reviewer's name, alternating
                            // navy/orange the same way the homepage testimonials do.
                            $nameParts = preg_split('/\s+/', trim($r->name));
                            $initials = strtoupper(substr($nameParts[0] ?? '', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
                            if ($initials === '') {
                                $initials = '?';
                            }
                            $avatarClass = ($reviewIndex % 2 === 1) ? 'sw-avatar sw-avatar-navy' : 'sw-avatar';
                            $reviewIndex++;
                            ?>

                            <div class="col-sm-4 mb-4">

                                <div class="sw-review-card h-100" itemprop="review" itemscope itemtype="https://schema.org/Review">

                                    <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/LocalBusiness">
                                        <meta itemprop="name" content="Packers and Movers in <?= $city ?>">
                                    </div>

                                    <div class="sw-quote-mark">&ldquo;</div>

                                    <div itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                                        <meta itemprop="bestRating" content="5">
                                        <meta itemprop="worstRating" content="1">
                                        <div class="sw-review-stars mb-2">
                                            <?php for ($i = 1; $i <= 5; $i++): ?><?= $i <= $r->stars ? '★' : '☆' ?><?php endfor; ?>
                                            <span class="visually-hidden"><span itemprop="ratingValue"><?= $r->stars ?></span>/5</span>
                                        </div>
                                    </div>

                                    <p class="fw-bold mb-1" itemprop="name"><?= ucfirst($r->r_title) ?></p>

                                    <p itemprop="reviewBody"><?= mb_strimwidth($r->r_desc, 0, 150, "..."); ?></p>

                                    <meta itemprop="datePublished" content="<?= $pdate ?>">

                                    <div class="d-flex align-items-center gap-3 mt-3">
                                        <span class="<?= $avatarClass ?>"><?= $initials ?></span>
                                        <div itemprop="author" itemscope itemtype="https://schema.org/Person">
                                            <div class="sw-review-name" itemprop="name"><?= ucfirst($r->name) ?></div>
                                            <div class="sw-review-route"><?= $em ?> &middot; <?= $r->posted_date ?></div>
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
                    <img src="<?= base_url('assets/images/stock/highway-transport.webp'); ?>"
                        alt="Sewika Trucks For shifting in <?= $city; ?>" class="img-fluid rounded-5 shadow"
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
                'a' => "There is no single fixed rate, honestly speaking. Every move is different. Some people have few items, some have a full house. Distance also matters. So we check the requirements first and then tell the price properly. At Sewika Packers and Movers in $city, we explain the cost instead of just giving a random number."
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
                'q' => "Are there hidden charges in $city?",
                'a' => "No hidden charges in $city. Whatever is discussed before shifting is followed. If there is anything extra like stairs or special handling, it is informed clearly."
            ],
            [
                'q' => "Can I track my goods in $city?",
                'a' => "Yes, you will have a driver number or regular updates from our side in $city. Customers are not kept in the dark."
            ],
            [
                'q' => "Do you also move office, car, or bike in $city?",
                'a' => "Yes, we handle office shifting, car transport and bike transport also in $city. Separate arrangements are done for these services."
            ],
            [
                'q' => "Why should I choose Sewika Packers and Movers in $city?",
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