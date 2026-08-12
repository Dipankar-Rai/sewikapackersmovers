<style>.certificate-box {overflow: hidden;}.certificate-box img {transition: transform 0.3s ease;}.certificate-box:hover img {transform: scale(1.08);}.lightbox {position: fixed;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0,0,0,0.8);display: none;align-items: center;justify-content: center;z-index: 999;}.lightbox img {max-width: 90%;max-height: 90%;}.lightbox:target {display: flex;}.lightbox-close {position: absolute;top: 20px;right: 20px;width: 40px;height: 40px;background: rgba(255,255,255,0.9);border-radius: 50%;display: flex;align-items: center;justify-content: center;text-decoration: none;color: #fff;font-size: 24px;font-weight: bold;z-index: 1000;transition: all 0.3s ease;background: rgba(0,0,0,0.5);}.lightbox-close:hover {background: rgba(0,0,0,0.8);transform: rotate(90deg);color: #fff;}@media (max-width: 767.98px) {.lightbox-close {top: 10px;right: 10px;width: 35px;height: 35px;font-size: 20px;}.lightbox img {max-width: 95%;max-height: 95%;}}</style>
<section class="certificate-section py-4">
    <div class="container">
        <h4 class="fs-3 fw-bold text-center mb-3 pt-5">Our <span class="text-danger">Certifications</span></h4>
        <p class="text-center mb-4">We are certified and trusted service providers with verified industry standards.</p>
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <figure class="certificate-box">
                    <a href="#img1">
                        <img src="<?= base_url('assets/images/gallery/certi1.png')?>" class="img-fluid rounded" alt="UDYAM Certified Packers and Movers Company" loading="lazy">
                    </a>
                    <figcaption class="small mt-2 text-center">UDYAM Certification</figcaption>
                </figure>
            </div>
            <div class="col-md-3 col-6">
                <figure class="certificate-box">
                    <a href="#img2">
                        <img src="<?= base_url('assets/images/gallery/certi10.png')?>" class="img-fluid rounded" alt="ISO Approved Packers and Movers" loading="lazy">
                    </a>
                    <figcaption class="small mt-2 text-center">ISO Approved</figcaption>
                </figure>
            </div>
            <div class="col-md-3 col-6">
                <figure class="certificate-box">
                    <a href="#img3">
                        <img src="<?= base_url('assets/images/gallery/certi2.png')?>" class="img-fluid rounded" alt="Government Registered Moving Company" loading="lazy">
                    </a>
                    <figcaption class="small mt-2 text-center">Govt. Registered</figcaption>
                </figure>
            </div>
            <div class="col-md-3 col-6">
                <figure class="certificate-box">
                    <a href="#img4">
                        <img src="<?= base_url('assets/images/gallery/certi3.png')?>" class="img-fluid rounded" alt="Money Receipt" loading="lazy">
                    </a>
                    <figcaption class="small mt-2 text-center">Money Receipt</figcaption>
                </figure>
            </div>
        </div>
    </div>
    <div id="img1" class="lightbox">
        <a href="#" class="lightbox-close">&times;</a>
        <img src="<?= base_url('assets/images/gallery/certi1.png')?>" alt="UDYAM Certification">
    </div>
    <div id="img2" class="lightbox">
        <a href="#" class="lightbox-close">&times;</a>
        <img src="<?= base_url('assets/images/gallery/certi10.png')?>" alt="ISO Approved">
    </div>
    <div id="img3" class="lightbox">
        <a href="#" class="lightbox-close">&times;</a>
        <img src="<?= base_url('assets/images/gallery/certi2.png')?>" alt="Government Registered">
    </div>
    <div id="img4" class="lightbox">
        <a href="#" class="lightbox-close">&times;</a>
        <img src="<?= base_url('assets/images/gallery/certi3.png')?>" alt="Money Receipt">
    </div>
</section>