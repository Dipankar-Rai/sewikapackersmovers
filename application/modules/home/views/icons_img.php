  <?php
$icon_size = "trust-img";

$call_link    = site_url('https://api.whatsapp.com/send?phone=+919630263460&text=%C2%A0I%C2%A0am%C2%A0looking%C2%A0for%C2%A0shifting%C2%A0with%C2%A0your%C2%A0company');
$call_img     = base_url('assets/images/icon/wh.jpg');
$call_alt     = "Call VP Max Packers and Movers";

$rating_link  = site_url('reviews');
$rating_img   = base_url('assets/images/icon/googlerating_img.webp');
$rating_alt   = "VP Max Packers and Movers Google Reviews";

$gallery_link = site_url('photo-gallery');
$gallery_img  = base_url('assets/images/icon/galleryimgicon.jpg');
$gallery_alt  = "VP Max Packers and Movers Image Gallery";

$video_link   = site_url('video-gallery');
$video_img    = base_url('assets/images/icon/you.png');
$video_alt    = "VP Max Packers and Movers Video Gallery";
?>

<div class="container py-4">
    <div class="row text-center align-items-center g-4">

        <div class="col-6 col-md-3">
            <a href="<?= $call_link; ?>" class="d-flex flex-column align-items-center justify-content-center text-decoration-none custom-link">
                <div class="img-wrapper d-flex align-items-center justify-content-center">
                    <img src="<?= $call_img; ?>" class="img-fluid trust-img" alt="<?= $call_alt; ?>">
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
                    <img src="<?= $gallery_img; ?>" class="img-fluid trust-img" alt="<?= $gallery_alt; ?>">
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

    .custom-h6 {
        font-size: 14px;
    }
}
</style>