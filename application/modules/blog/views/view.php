<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1><?= html_escape(@$query[0]->title) ?></h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li><a href="<?= site_url('blog') ?>">Blog</a></li>
      <li>Article</li>
    </ul>
  </div>
</section>

<main class="main">
  <div class="blog-single-section py-5">
    <div class="container">
      <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
          <article class="blog-article">
            <!-- Featured Image -->
            <div class="article-featured-img mb-4">
              <?php if (@$query[0]->image && file_exists(FCPATH . 'assets/uploads/blog/' . @$query[0]->image)): ?>
                <img src="<?= base_url('assets/uploads/blog/' . @$query[0]->image) ?>" 
                     alt="<?= html_escape(@$query[0]->title) ?>" 
                     class="img-fluid rounded-3">
              <?php else: ?>
                <img src="<?= base_url('assets/img/blog/bs-3.jpg') ?>" 
                     alt="Default Blog Image" 
                     class="img-fluid rounded-3">
              <?php endif; ?>
            </div>
            
            <!-- Article Meta -->
            <div class="article-meta d-flex justify-content-between align-items-center mb-4">
              <div class="meta-left">
                <span class="publish-date me-3">
                  <i class="fas fa-calendar-alt me-2"></i>
                  <?= date('M d, Y', strtotime(@$query[0]->timestamp)) ?>
                </span>
                <span class="view-count">
                  <i class="fas fa-eye me-2"></i>
                  <?= @$query[0]->views ?> Views
                </span>
              </div>
              <div class="meta-right">
                <button class="share-btn" data-bs-toggle="modal" data-bs-target="#shareModal">
                  <i class="fas fa-share-alt me-2"></i> Share
                </button>
              </div>
            </div>
            
            <!-- Article Content -->
            <div class="article-content">
              <div class="article-text">
                <?= @$query[0]->description ?>
              </div>
            </div>
          </article>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
          <aside class="blog-sidebar">
            <!-- Recent Posts -->
            <div class="sidebar-widget recent-posts-widget mb-5">
              <h4 class="widget-title">Recent Posts</h4>
              <div class="recent-posts-list">
                <?php if (!empty($recent_posts)): ?>
                  <?php foreach ($recent_posts as $post): ?>
                    <div class="recent-post-item d-flex mb-3">
                      <div class="post-thumb me-3">
                        <?php
                        $imagePath = base_url() . "assets/uploads/blog/" . $post['image'];
                        $imageFilePath = FCPATH . 'assets/uploads/blog/' . $post['image'];
                        if (empty($post['image']) || !file_exists($imageFilePath)) {
                          $imagePath = base_url('assets/img/blog/bs-3.jpg');
                        }
                        ?>
                        <img src="<?= $imagePath ?>" alt="<?= html_escape($post['title']) ?>" class="img-fluid rounded">
                      </div>
                      <div class="post-info">
                        <h5 class="post-title">
                          <a href="<?= site_url('blog/read/' . url_title($post['title']) . '/' . $post['b_id']) ?>">
                            <?= html_escape($post['title']) ?>
                          </a>
                        </h5>
                        <span class="post-date">
                          <i class="far fa-clock me-1"></i>
                          <?= date('M d, Y', strtotime($post['timestamp'])) ?>
                        </span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <p class="text-muted">No recent posts available.</p>
                <?php endif; ?>
              </div>
            </div>
            
            <!-- Social Links -->
            <div class="sidebar-widget social-widget">
              <h4 class="widget-title">Follow Us</h4>
              <div class="social-links d-flex justify-content-between">
                <a href="<?= $facebookhtml ?>" target="_blank" class="social-link facebook">
                  <i class="fab fa-facebook-f"></i>
                </a>
                <a href="<?= $twitterhtml ?>" target="_blank" class="social-link twitter">
                  <i class="fab fa-x-twitter"></i>
                </a>
                <a href="<?= $instagramhtml ?>" target="_blank" class="social-link instagram">
                  <i class="fab fa-instagram"></i>
                </a>
                <a href="<?= $youtubehtml ?>" target="_blank" class="social-link youtube">
                  <i class="fab fa-youtube"></i>
                </a>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Share Modal -->
  <div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="shareModalLabel">Share This Article</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="share-buttons">
            <a href="#" class="share-button facebook" onclick="shareOnFacebook()">
              <i class="fab fa-facebook-f"></i> Facebook
            </a>
            <a href="#" class="share-button twitter" onclick="shareOnTwitter()">
              <i class="fab fa-twitter"></i> Twitter
            </a>
            <a href="#" class="share-button whatsapp" onclick="shareOnWhatsApp()">
              <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
            <a href="#" class="share-button linkedin" onclick="shareOnLinkedIn()">
              <i class="fab fa-linkedin-in"></i> LinkedIn
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "<?= addslashes(@$query[0]->title) ?>",
  "image": [
    "<?php if (@$query[0]->image && file_exists(FCPATH . 'assets/uploads/blog/' . @$query[0]->image)): ?>
    <?= base_url('assets/uploads/blog/' . @$query[0]->image) ?>
    <?php else: ?>
    <?= base_url('assets/img/blog/bs-3.jpg') ?>
    <?php endif; ?>"
  ],
  "datePublished": "<?= date('c', strtotime(@$query[0]->date)) ?>",
  "dateModified": "<?= date('c', strtotime(@$query[0]->timestamp)) ?>",
  "author": {
    "@type": "Person",
    "name": "Admin"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Jay Packers and Movers",
    "logo": {
      "@type": "ImageObject",
      "url": "<?= base_url('assets/img/logo/logo.png') ?>"
    }
  },
  "description": "<?= addslashes(substr(@$query[0]->description, 0, 160)) ?>",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?= current_url() ?>"
  }
}
</script>

<script>
  // Share functions
  function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
    return false;
  }
  
  function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(document.title);
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank');
    return false;
  }
  
  function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(document.title);
    window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
    return false;
  }
  
  function shareOnLinkedIn() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank');
    return false;
  }
</script>