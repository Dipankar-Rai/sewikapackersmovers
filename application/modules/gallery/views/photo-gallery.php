
<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1>Gallery</h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li>Gallery</li>
    </ul>
  </div>
</section>

<!-- Gallery Section -->
<section id="gallery-section" class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Image 1 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="project-box position-relative overflow-hidden rounded shadow-sm">
                    <a href="<?= base_url('assets/images/aboutcompay.webp')?>" data-fancybox="gallery" data-caption="Gallery Image 1">
                        <img src="<?= base_url('assets/images/aboutcompay.webp')?>" alt="Gallery Image 1" class="img-fluid w-100 rounded project-img" loading="lazy">
                        <div class="project-overlay d-flex align-items-center justify-content-center">
                            <i class="fa fa-search-plus fa-2x text-white"></i>
                        </div>
                    </a>
                </div>
            </div>
            
            <!-- Image 2 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="project-box position-relative overflow-hidden rounded shadow-sm">
                    <a href="<?= base_url('assets/images/stock/night-haul.webp')?>" data-fancybox="gallery" data-caption="Gallery Image 2">
                        <img src="<?= base_url('assets/images/stock/night-haul.webp')?>" alt="Gallery Image 2" class="img-fluid w-100 rounded project-img" loading="lazy">
                        <div class="project-overlay d-flex align-items-center justify-content-center">
                            <i class="fa fa-search-plus fa-2x text-white"></i>
                        </div>
                    </a>
                </div>
            </div>
            
            <!-- Image 3 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="project-box position-relative overflow-hidden rounded shadow-sm">
                    <a href="<?= base_url('assets/images/stock/warehouse-racking.webp')?>" data-fancybox="gallery" data-caption="Gallery Image 3">
                        <img src="<?= base_url('assets/images/stock/warehouse-racking.webp')?>" alt="Gallery Image 3" class="img-fluid w-100 rounded project-img" loading="lazy">
                        <div class="project-overlay d-flex align-items-center justify-content-center">
                            <i class="fa fa-search-plus fa-2x text-white"></i>
                        </div>
                    </a>
                </div>
            </div>
            
            <!-- Image 4 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="project-box position-relative overflow-hidden rounded shadow-sm">
                    <a href="<?= base_url('assets/images/loading.jpg')?>" data-fancybox="gallery" data-caption="Gallery Image 4">
                        <img src="<?= base_url('assets/images/loading.jpg')?>" alt="Gallery Image 4" class="img-fluid w-100 rounded project-img" loading="lazy">
                        <div class="project-overlay d-flex align-items-center justify-content-center">
                            <i class="fa fa-search-plus fa-2x text-white"></i>
                        </div>
                    </a>
                </div>
            </div>
            
            <!-- Image 5 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="project-box position-relative overflow-hidden rounded shadow-sm">
                    <a href="<?= base_url('assets/images/project_1.webp')?>" data-fancybox="gallery" data-caption="Gallery Image 5">
                        <img src="<?= base_url('assets/images/project_1.webp')?>" alt="Gallery Image 5" class="img-fluid w-100 rounded project-img" loading="lazy">
                        <div class="project-overlay d-flex align-items-center justify-content-center">
                            <i class="fa fa-search-plus fa-2x text-white"></i>
                        </div>
                    </a>
                </div>
            </div>
            
            <!-- Image 6 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="project-box position-relative overflow-hidden rounded shadow-sm">
                    <a href="<?= base_url('assets/images/stock/highway-transport.webp')?>" data-fancybox="gallery" data-caption="Gallery Image 6">
                        <img src="<?= base_url('assets/images/stock/highway-transport.webp')?>" alt="Gallery Image 6" class="img-fluid w-100 rounded project-img" loading="lazy">
                        <div class="project-overlay d-flex align-items-center justify-content-center">
                            <i class="fa fa-search-plus fa-2x text-white"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.project-img {
    transition: transform 0.3s ease;
}
.project-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    opacity: 0;
    transition: opacity 0.3s ease;
}
.project-box:hover .project-overlay {
    opacity: 1;
}
.project-box:hover .project-img {
    transform: scale(1.05);
}
</style>