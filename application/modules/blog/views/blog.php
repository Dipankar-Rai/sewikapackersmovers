<?php
// Ensure no output or whitespace before this PHP block
$this->load->database();
?>
<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
    <div class="auto-container">
        <h1>Our Blog</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= site_url('') ?>">Home</a></li>
            <li>Blog</li>
        </ul>
    </div>
</section>
<main class="main">
<div class="blog-area py-5 mt-5 mb-5">
        <div class="container">
            <div class="row mb-3">
                <div class="col-lg-6 mx-auto">
                    <div class="site-heading text-center wow fadeInDown" data-wow-delay=".25s">
                        <!-- <span class="site-title-tagline"><i class="fas fa-truck-container"></i> Our Blog</span> -->
                        <h2 class="site-title">Our Latest News & <span>Blog</span></h2>
                        <div class="heading-divider"></div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
            <?php
$schemaData = [];

foreach ($query->result() as $b):

$titleUrlEncoded = rtrim(str_replace("--", "-", urlencode(str_replace(" ", "-", str_replace(",", " ", $b->title)))), "-");
$link = strtolower(site_url('blog/read/' . $titleUrlEncoded . '/' . $b->b_id));
$img = $b->image ? base_url("assets/uploads/blog/{$b->image}") : base_url('assets/img/blog/bs-3.jpg');

$date = DateTime::createFromFormat('d/m/Y', $b->date);
$day = $date ? $date->format('d') : '--';
$month = $date ? $date->format('M') : '--';
                    $schemaData[] = [
                        "@context" => "https://schema.org",
                        "@type" => "BlogPosting",
                        "headline" => $b->title,
                        "image" => $img,
                        "datePublished" => $b->date,
                        "author" => [
                            "@type" => "Person",
                            "name" => "Admin"
                        ],
                        "publisher" => [
                            "@type" => "Organization",
                            "name" => "Vp Max Packers and Movers",
                            "logo" => [
                                "@type" => "ImageObject",
                                "url" => base_url('assets/img/logo/logo.png')
                            ]
                        ],
                        "description" => implode(' ', array_slice(explode(' ', $b->description), 0, 15)) . '...'
                    ];
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="blog-item wow fadeInUp shadow " data-wow-delay=".25s">
                        <div class="blog-item-img">
                            <img src="<?= $img ?>" alt="<?= $b->title ?>">
                            <div class="blog-date">
                                <strong><?= $day ?></strong>
                                <span><?= $month ?></span>
                            </div>
                        </div>
                        <div class="blog-item-info">
                            <div class="blog-item-meta">
                                <ul>
                                    <li><a href="<?= $link ?>"><i class="far fa-user-circle"></i> By Admin</a></li>
                                    <li><a href="<?= $link ?>"><i class="far fa-eye"></i> <?= $b->views ?> Views</a></li>
                                </ul>
                            </div>
                            <h4 class="blog-title">
                                <a href="<?= $link ?>"><?= $b->title ?></a>
                            </h4>
                            <p>
                                <?= implode(' ', array_slice(explode(' ', $b->description), 0, 15)) ?>...
                            </p>
                            <a class="theme-btn" href="<?= $link ?>">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (!empty($pagination)): ?>
<div class="row mt-5">
    <div class="col-12 text-center">
        <?= $pagination ?>
    </div>
</div>
<?php endif; ?>
            </div>
        </div>
    </div>
</main>  
<script type="application/ld+json">
<?= json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<style>
    /* ===============================
   BLOG SECTION
================================= */

.blog-area {
    background: #f9fafc;
}

.site-heading .site-title {
    font-size: 36px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
}

.site-heading .site-title span {
    color: #ff5e14;
}

.heading-divider {
    width: 80px;
    height: 4px;
    background: #ff5e14;
    margin: 15px auto 0;
    border-radius: 5px;
}

/* ===============================
   BLOG CARD
================================= */

.blog-item {
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    transition: all 0.35s ease;
    height: 100%;
}

.blog-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
}

/* ===============================
   BLOG IMAGE
================================= */

.blog-item-img {
    position: relative;
    overflow: hidden;
}

.blog-item-img img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.blog-item:hover .blog-item-img img {
    transform: scale(1.08);
}

/* ===============================
   BLOG DATE BADGE
================================= */

.blog-date {
    position: absolute;
    left: 15px;
    bottom: 15px;
    background: #ff5e14;
    color: #ffffff;
    width: 65px;
    height: 65px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(255, 94, 20, 0.4);
}

.blog-date strong {
    display: block;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.2;
    margin-top: 10px;
}

.blog-date span {
    font-size: 13px;
    text-transform: uppercase;
}

/* ===============================
   BLOG CONTENT
================================= */

.blog-item-info {
    padding: 22px;
}

.blog-item-meta ul {
    display: flex;
    gap: 18px;
    padding: 0;
    margin: 0 0 12px;
    list-style: none;
}

.blog-item-meta ul li a {
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
    text-decoration: none;
}

.blog-item-meta ul li i {
    color: #ff5e14;
    margin-right: 5px;
}

/* ===============================
   BLOG TITLE
================================= */

.blog-title a {
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    text-decoration: none;
    display: inline-block;
    margin-bottom: 10px;
    transition: color 0.3s ease;
}

.blog-title a:hover {
    color: #ff5e14;
}

/* ===============================
   BLOG DESCRIPTION
================================= */

.blog-item-info p {
    font-size: 14.5px;
    line-height: 1.7;
    color: #475569;
    margin-bottom: 18px;
}

/* ===============================
   READ MORE BUTTON
================================= */

.theme-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ff5e14;
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.35s ease;
}

.theme-btn i {
    font-size: 13px;
    transition: transform 0.3s ease;
}

.theme-btn:hover {
    background: #0f172a;
    color: #ffffff;
}

.theme-btn:hover i {
    transform: translateX(4px);
}

/* ===============================
   RESPONSIVE FIXES
================================= */

@media (max-width: 991px) {
    .blog-item-img img {
        height: 210px;
    }
}

@media (max-width: 575px) {
    .site-heading .site-title {
        font-size: 28px;
    }

    .blog-item-img img {
        height: 200px;
    }
}
/* ===============================
   PAGINATION
================================= */

.styled-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    list-style: none;
    padding: 0;
    /* margin: 40px 0 0; */
}

.styled-pagination li {
    display: inline-block;
}

.styled-pagination li a,
.styled-pagination li span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 42px;
    padding: 0 14px;
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    background: #ffffff;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    transition: all 0.3s ease;
}

/* Hover */
.styled-pagination li a:hover {
    background: #ff5e14;
    color: #ffffff;
    border-color: #ff5e14;
    box-shadow: 0 8px 18px rgba(255, 94, 20, 0.35);
}

/* Active Page */
.styled-pagination li.active a,
.styled-pagination li span.current {
    background: #ff5e14;
    color: #ffffff;
    border-color: #ff5e14;
    cursor: default;
    box-shadow: 0 8px 18px rgba(255, 94, 20, 0.35);
}

/* Disabled (Prev/Next on edge pages) */
.styled-pagination li.disabled span {
    opacity: 0.5;
    cursor: not-allowed;
    background: #f1f5f9;
}

/* Arrow icons (optional) */
.styled-pagination li a i {
    font-size: 13px;
}

/* ===============================
   MOBILE OPTIMIZATION
================================= */

@media (max-width: 575px) {
    .styled-pagination {
        gap: 6px;
    }

    .styled-pagination li a,
    .styled-pagination li span {
        min-width: 36px;
        height: 36px;
        font-size: 13px;
        padding: 0 10px;
    }
}

</style>
