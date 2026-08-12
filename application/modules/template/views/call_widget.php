<div id="hamburger" class="pulse">
    <div id="wrapper">
        <span class="icon-bar" id="one"></span>
        <span class="icon-bar" id="two"></span>
        <span class="icon-bar" id="thr"></span>
    </div>
</div>

<div class="fabnav" id="whatsapp">
    <a href="https://api.whatsapp.com/send?phone=+919630263460&text=%C2%A0I%C2%A0am%C2%A0looking%C2%A0for%C2%A0shifting%C2%A0with%C2%A0your%C2%A0company" target="_blank">
        <i class="fab fa-whatsapp" style="color: #45bd62"></i>
    </a>
</div>
<div class="fiber" id="new">
    <a href="https://api.whatsapp.com/send?phone=+919630263460&text=%C2%A0I%C2%A0am%C2%A0looking%C2%A0for%C2%A0shifting%C2%A0with%C2%A0your%C2%A0company" target="_blank">
        <p class="text-white" style="margin-top:-10px;">Whatsapp Us Now</p>
    </a>
</div>

<div class="fabnav" id="phone">
    <a href="tel:+919630263460">
        <i class="fas fa-phone-alt" style="color: #0164e1"></i>
    </a>
</div>
<div class="fiber" id="new1">
    <a href="tel:+919630263460">
        <p class="text-white" style="margin-top:-30px;">Contact Our Team</p>
    </a>
</div>

<div class="fabnav" id="share">
    <a href="<?= site_url('our-location') ?>">
        <i class="fas fa-map-marker-alt" style="color:red"></i>
    </a>
</div>
<div class="fiber" id="new3">
    <a href="<?= site_url('our-location') ?>">
        <p class="text-white" style="margin-top:-55px;">Branch Locator</p>
    </a>
</div>

<div class="fabnav" id="trip">
    <a href="<?= site_url('track-shipment') ?>">
        <i class="fas fa-truck" style="color:red;"></i>
    </a>
</div>
<div class="fiber" id="new4">
    <a href="<?= site_url('track-shipment') ?>">
        <p class="text-white" style="margin-top:-55px;">Trace Your Moving</p>
    </a>
</div>

<div id="faboverlay"></div>


<a href="<?= site_url('track-shipment') ?>" class="track-btn">
    <i class="bi bi-geo-alt-fill"></i>Track Consignment
</a>

<div class="floating-contact">
    <a href="https://api.whatsapp.com/send?phone=+919630263460&text=%C2%A0I%C2%A0am%C2%A0looking%C2%A0for%C2%A0shifting%C2%A0with%C2%A0your%C2%A0company" target="_blank" class="contact-icon whatsapp" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a href="tel:9630263460" target="_blank" class="contact-icon call" title="Call Us">
        <i class="fas fa-phone-alt"></i>
    </a>
</div>

<a href="#qteModal" data-bs-target="#qteModal" data-bs-toggle="modal" class="gw-float-quote" aria-label="Get quote in 30 minutes">
    <span class="gw-pulse-ring"></span>
    <span class="gw-quote-text">
        <i class="fas fa-shipping-fast"></i>
        Get Quote in 30 Min
    </span>
</a>
<style>
 #hamburger{z-index:99999;position:fixed;display:flex;flex-direction:column;justify-content:center;align-items:center;bottom:16%!important;left:20px;background-color:#e21b22;width:56px;height:56px;border-radius:50%;cursor:pointer;box-shadow:2px 2px 10px rgb(10 10 10 / .3);transition:all 0.2s ease-in-out}#hamburger .icon-bar{display:block;background-color:#FFF;width:22px;height:2px;transition:all 0.3s ease-in-out}#hamburger .icon-bar+.icon-bar{margin-top:4px}.fabnav{z-index:99991;position:fixed;bottom:18.5%;left:20px;width:56px;height:56px;border-radius:50%;background-color:#f9f9f9;display:flex;flex-direction:column;justify-content:center;align-items:center;visibility:hidden;opacity:0;box-shadow:3px 3px 10px 0 rgb(0 0 0 / .48);cursor:pointer;transition:all 0.3s ease-in}.fabnav a{display:flex;align-items:center;justify-content:center;width:100%;height:100%;text-decoration:none}.fabnav i{font-size:26px;border-radius:50%;padding:10px}#whatsapp.show{transform:translateY(-125%)}#phone.show{transform:translateY(-250%)}#share.show{transform:translateY(-375%)}#trip.show{transform:translateY(-500%)}#hamburger.show{box-shadow:7px 7px 10px 0 rgb(0 0 0 / .48)}#hamburger.show #wrapper{transition:transform 0.4s ease-in-out;transform:rotateZ(90deg)}#hamburger.show #one{transform:translateY(6px) rotateZ(45deg) scaleX(.9)}#hamburger.show #thr{transform:translateY(-6px) rotateZ(-45deg) scaleX(.9)}#hamburger.show #two{opacity:0}.fabnav.show{visibility:visible;opacity:1}.fiber p{text-align:left;color:#fff;font-weight:600}.fiber{z-index:99999;position:fixed;bottom:18.5%;left:90px;width:180px;height:48px;display:flex;flex-direction:column;justify-content:center;cursor:pointer;visibility:hidden;opacity:0;transition:all 0.3s ease-in}.fiber.show{visibility:visible;opacity:1}#new.show{transform:translateY(-125%)}#new1.show{transform:translateY(-250%)}#new3.show{transform:translateY(-375%)}#new4.show{transform:translateY(-500%)}#faboverlay{z-index:9999;position:fixed;top:0;left:0;width:100%;height:100%;background:rgb(0 0 0 / 70%);visibility:hidden;opacity:0;transition:all 0.2s ease-in}#faboverlay.show{visibility:visible;opacity:1}.gw-float-quote{position:fixed;left:12px;top:90%;transform:translateY(-50%);background:linear-gradient(135deg,#ff3b3b,#c60000);color:#fff;text-decoration:none;height:56px;padding:0 18px;border-radius:40px;display:inline-flex;align-items:center;justify-content:center;gap:10px;font-size:14px;font-weight:700;z-index:9999;box-shadow:0 10px 25px rgb(198 0 0 / .4);transition:all .35s ease}.gw-pulse-ring{position:absolute;width:100%;height:100%;border-radius:40px;background:rgb(198 0 0 / .4);animation:gwPulse 1.8s infinite;z-index:-1}@keyframes gwPulse{0%{transform:scale(1);opacity:.5}100%{transform:scale(1.3);opacity:0}}.gw-quote-text{display:inline-flex;align-items:center;gap:8px;white-space:nowrap}.gw-quote-text i{font-size:18px}.gw-float-quote:hover{background:linear-gradient(135deg,#e60000,#a80000);box-shadow:0 14px 30px rgb(198 0 0 / .55);transform:translateY(-50%) translateX(4px);color:#fff}.track-btn{position:fixed;right:0;top:59%;transform:translateY(-50%);writing-mode:vertical-rl;text-orientation:mixed;background:#22d9ea;color:#fff;padding:15px 12px;font-weight:600;font-size:14px;border-radius:8px 0 0 8px;text-decoration:none;z-index:1000;box-shadow:-3px 0 15px rgb(0 0 0 / .2);transition:.3s}.track-btn:hover{background:#22d9ea;color:#fff;padding-right:18px}.track-btn i{margin-bottom:8px;font-size:16px}@media (max-width:768px){.gw-float-quote{position:fixed;left:0;right:0;top:auto;bottom:0;transform:none;width:100%;height:60px;border-radius:0;padding:0 20px;font-size:15px;justify-content:center;box-shadow:0 -5px 20px rgb(0 0 0 / .15);border-top:1px solid rgb(255 255 255 / .1)}.gw-pulse-ring{border-radius:0;animation:none;display:none}#hamburger{bottom:85px!important}.fabnav,.fiber{bottom:85px!important}}
</style>

<script>
   $('#hamburger').click(function(){$('#hamburger').toggleClass('show');$('#faboverlay').toggleClass('show');$('.fabnav').toggleClass('show');$('.fiber').toggleClass('show')});$('#faboverlay').click(function(){$('#hamburger').toggleClass('show');$('#faboverlay').toggleClass('show');$('.fabnav').toggleClass('show');$('.fiber').toggleClass('show')})
</script>