<?php
/**
 * Floating action buttons — bottom right of every page.
 *
 * This replaces the four overlapping widget systems the old version shipped
 * (a fan-out FAB menu, a vertical "Track" tab, a WhatsApp/call pair and a
 * "Get Quote in 30 Min" bar). They competed for the same corner and each
 * hard-coded its own phone number.
 *
 * Now there is one stack, and every number comes from the company details
 * block in application/third_party/MX/Controller.php.
 */
?>
<div class="sw-fab-stack">

  <a class="sw-fab sw-fab-whatsapp" href="<?= $whatsapphtml ?>"
     target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <a class="sw-fab sw-fab-call" href="<?= $phonehtml ?>"
     aria-label="Call us" title="Call us">
    <i class="fas fa-phone-alt"></i>
  </a>

  <a class="sw-fab sw-fab-track" href="<?= site_url('track-shipment') ?>"
     aria-label="Track your consignment" title="Track consignment">
    <i class="fas fa-truck"></i>
  </a>

</div>
