<?php
$st = strtolower(str_replace(" ", "-", $state));
include "data/$st.php";
$state = ucwords($state);
?>

<main class="main">
    <section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
        <div class="auto-container">
            <h1><?= $state ?></h1>
            <ul class="bread-crumb clearfix">
                <li><a href="<?= site_url('') ?>">Home</a></li>
                <li><a href="<?= site_url('our-location') ?>">Branch</a></li>
                <li><?= $state ?></li>
            </ul>
        </div>
    </section>

    <div class="our-service-page">
        <div class="container feature-content-section">
            <div class="row">
                <?php
                $st = str_replace(" ", "-", $state);
                foreach ($cities as $ct) :
                    $link = urlencode(strtolower(str_replace(" ", "-", $ct['nm'])));
                    $statename = urlencode(strtolower(str_replace(" ", "-", $st)));
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
                        <a href="<?= site_url("packers-and-movers-in-$link-$statename") ?>" class="city-card-link">
                            <div class="city-card card border-0 shadow h-100">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div class="icon">
                                        <img src="<?= base_url() ?>/assets/images/state/location1.png" alt="<?= $ct['nm'] ?>" loading="lazy">
                                    </div>
                                    <div>
                                        <h5><span class="">Packers and Movers in</span> <?= $ct['nm'] ?></h5> 
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>