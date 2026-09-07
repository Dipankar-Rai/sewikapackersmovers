  <?php
$icon_size = "trust-img";

/* WhatsApp link built from the central number, not a literal. site_url() was
   also wrapping an absolute URL, which produced a broken double-prefixed href. */
$call_link    = $whatsapphtml . '?text=' . rawurlencode('I am looking for shifting with your company');

$rating_link  = site_url('reviews');
$rating_img   = base_url('assets/images/icon/googlerating_img.webp');
$rating_alt   = "Sewika Packers and Movers Google Reviews";

$gallery_link = site_url('photo-gallery');

$video_link   = site_url('video-gallery');
$video_img    = base_url('assets/images/icon/you.png');
$video_alt    = "Sewika Packers and Movers Video Gallery";
?>

<div class="container py-4">
    <div class="row text-center align-items-center g-4">

        <div class="col-6 col-md-3">
            <a href="<?= $call_link; ?>" class="d-flex flex-column align-items-center justify-content-center text-decoration-none custom-link">
                <div class="img-wrapper d-flex align-items-center justify-content-center">
                    <i class="fab fa-whatsapp trust-icon" style="color:#25D366;" aria-hidden="true"></i>
                </div>
                <span class="mt-2 custom-h6">WhatsApp</span>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="<?= $rating_link; ?>" class="d-flex flex-column align-items-center justify-content-center text-decoration-none custom-link">
                <div class="img-wrapper d-flex align-items-center justify-content-center">
                    <img src="<?= $rating_img; ?>" class="img-fluid trust-img" alt="<?= $rating_alt; ?>">
                </div>
                <span class="mt-2 custom-h6">Google Reviews</span>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="<?= $gallery_link; ?>" class="d-flex flex-column align-items-center justify-content-center text-decoration-none custom-link">
                <div class="img-wrapper d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-images trust-icon" style="color:#f0600c;" aria-hidden="true"></i>
                </div>
                <span class="mt-2 custom-h6">Image Gallery</span>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="<?= $video_link; ?>" class="d-flex flex-column align-items-center justify-content-center text-decoration-none custom-link">
                <div class="img-wrapper d-flex align-items-center justify-content-center">
                    <img src="<?= $video_img; ?>" class="img-fluid trust-img" alt="<?= $video_alt; ?>">
                </div>
                <span class="mt-2 custom-h6">Video Gallery</span>
            </a>
        </div>

    </div>
</div>

<style>
/* ---- Image wrapper setup to keep all dimensions equal ---- */
.img-wrapper {
    width: 110px;
    height: 110px;
}

.trust-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

/* Icon-font versions (WhatsApp, Image Gallery) — just the glyph, no
   background tile, sized to fill the wrapper the way the raster icons did. */
.trust-icon {
    font-size: 64px;
    line-height: 1;
}

/* ---- Typography & Link alignment fixes ---- */
.custom-link {
    color: #222 !important;
}

.custom-link:hover {
    color: #000 !important;
}

.custom-h6 {
    font-size: 16px;
    font-weight: 600;
    margin: 8px 0 0 0; /* consistent padding from image bottom */
    text-align: center;
}

/* ---- Responsive Viewport Adjustments ---- */
@media (max-width: 767px) {
    .img-wrapper {
        width: 80px;
        height: 80px;
    }

    .trust-icon {
        font-size: 46px;
    }

    .custom-h6 {
        font-size: 14px;
    }
}
</style>