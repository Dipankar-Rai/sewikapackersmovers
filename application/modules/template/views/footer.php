<?php  include('call_widget.php') ?>

<footer>
	<div class="top_footer_info__block ptb-20 ">
		<div class="container">
			<div class="row">
				<div class="col-md-4">
					<div class="single_info__block">
						<div class="info-icon">
							<i class="fas fa-phone-alt" aria-hidden="true"></i>
						</div>
						<div class="info-content">
							<span class="info-main"><a class="info-main text-white"
									href="<?= ($phonehtml) ?>"><?= ($phone) ?></a></span>
							<span class="info-sub fw-bold ">Monday-Saturday, 9am-7pm</span>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="single_info__block">
						<div class="info-icon">
							<i class="fas fa-envelope" aria-hidden="true"></i>
						</div>
						<div class="info-content">
							<span class="info-main"><a class="info-main text-white"
									href="<?= ($mailhtml) ?>"><?= ($mail) ?></a></span>
							<span class="info-sub fw-bold">Monday-Saturday, 9am-7pm</span>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="single_info__block">
						<div class="info-icon">
							<i class="fas fa-file-alt" aria-hidden="true"></i>
						</div>
						<div class="info-content">
							<span class="info-main">Request a quote</span>
							<span class="info-sub fw-bold">Get all the information</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="main_footer__block pb-0 pt-60">
		<div class="container">
			<div class="row">
				<div class="col-lg-3">
					<div class="footer_box__block">
						<span class="heading-h4">About Us</span>
						<p>Our Packers and Movers come with the top quality packing inventories to efficiently pack your
							manage goods to insure total security and safety of particulars. </p><br>
						<a href="<?= site_url("about") ?>" class="btn-text">Know More</a>
						<div class="payment-methods ">
							<br>
							<br>
							<br>
							<p>We accept payments by:</p>
							<img src="<?= base_url() ?>assets/images/icon/payment_icons.png" style="width:100%;"
								alt="payment-methods-img" loading="lazy">
						</div>

					</div>
				</div>
				<div class="col-lg-3 mt-sm-30 mt-xs-30">
					<div class="footer_box__block">
						<span class="heading-h4">Quick links</span>
						<ul>
							<li><a class="fotter-arrow" href="<?= site_url("") ?>">Home</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("about") ?>">About us</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("photo-gallery") ?>">Gallery</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("contacts") ?>">Contact Us</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("reviews") ?>">Review</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("blog") ?>">Blog</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 mt-xs-30 mt-sm-30">
					<div class="footer_box__block">
						<span class="heading-h4">Our Services</span>
						<ul>
							<li><a class="fotter-arrow" href="<?= site_url("car-transportation-service") ?>">Car
									Transportation</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("bike-transportation-service") ?>">Bike
									Transportation</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("domestic-shifting") ?>">Domestic
									Shifting</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("international-shifting") ?>">International
									Shifting</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("household-shifting") ?>">Household
									Shifting</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("loading-and-unloading") ?>">Loading and
									Unloading</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("local-shifting") ?>">Local Shifting</a></li>
							<li><a class="fotter-arrow" href="<?= site_url("office-shifting") ?>">Office Shifting</a>
							</li>
							<li><a class="fotter-arrow"
									href="<?= site_url("warehouse-and-storage-services") ?>">Warehouse & Storage
									Services</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 mt-sm-30 mt-xs-30">
					<div class="footer_box__block address-box">
						<span class="heading-h4">Contact info</span>
						<ul>
							<li><i class="fa fa-phone"></i>
								<p>Call Us <a href="<?= ($phonehtml) ?>"> <?= ($phone) ?></a></p>
							</li>
							<li><i class="fa fa-solid fa-envelope"></i>
								<p><a href="<?= ($mailhtml) ?>"><?= ($mail) ?></a></p>
							</li>
							<li><i class="fa fa-map-marker"></i>
								<address class="ps-4"><?= ($address) ?></address>
							</li>
							<li><i class="fa fas fa-clock"></i>
								<p>Monday-Saturday, 9am-7pm<br>Sunday Closed</p>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<?php
			$topCities = [
				['slug' => 'mumbai-packers-movers-maharashtra', 'name' => 'Mumbai'],
				['slug' => 'delhi-packers-movers-delhi', 'name' => 'Delhi'],
				['slug' => 'bengaluru-packers-movers-karnataka', 'name' => 'Bengaluru'],
				['slug' => 'chennai-packers-movers-tamil-nadu', 'name' => 'Chennai'],
				['slug' => 'hyderabad-packers-movers-telangana', 'name' => 'Hyderabad'],
				['slug' => 'kolkata-packers-movers-west-bengal', 'name' => 'Kolkata'],
				['slug' => 'pune-packers-movers-maharashtra', 'name' => 'Pune'],
				['slug' => 'ahmedabad-packers-movers-gujarat', 'name' => 'Ahmedabad'],
				['slug' => 'jaipur-packers-movers-rajasthan', 'name' => 'Jaipur'],
				['slug' => 'chandigarh-packers-movers-chandigarh', 'name' => 'Chandigarh'],
				['slug' => 'gurgaon-packers-movers-haryana', 'name' => 'Gurgaon'],
				['slug' => 'noida-packers-movers-uttar-pradesh', 'name' => 'Noida'],
				['slug' => 'faridabad-packers-movers-haryana', 'name' => 'Faridabad'],
				['slug' => 'ghaziabad-packers-movers-uttar-pradesh', 'name' => 'Ghaziabad'],
				['slug' => 'lucknow-packers-movers-uttar-pradesh', 'name' => 'Lucknow'],
				['slug' => 'kanpur-packers-movers-uttar-pradesh', 'name' => 'Kanpur'],
				['slug' => 'indore-packers-movers-madhya-pradesh', 'name' => 'Indore'],
				['slug' => 'bhopal-packers-movers-madhya-pradesh', 'name' => 'Bhopal'],
				['slug' => 'nagpur-packers-movers-maharashtra', 'name' => 'Nagpur'],
				['slug' => 'surat-packers-movers-gujarat', 'name' => 'Surat'],
				['slug' => 'vadodara-packers-movers-gujarat', 'name' => 'Vadodara'],
				['slug' => 'rajkot-packers-movers-gujarat', 'name' => 'Rajkot'],
				['slug' => 'udaipur-packers-movers-rajasthan', 'name' => 'Udaipur'],
				['slug' => 'jodhpur-packers-movers-rajasthan', 'name' => 'Jodhpur'],
				['slug' => 'amritsar-packers-movers-punjab', 'name' => 'Amritsar'],
				['slug' => 'ludhiana-packers-movers-punjab', 'name' => 'Ludhiana'],
				['slug' => 'patiala-packers-movers-punjab', 'name' => 'Patiala'],
				['slug' => 'dehradun-packers-movers-uttarakhand', 'name' => 'Dehradun'],
				['slug' => 'haridwar-packers-movers-uttarakhand', 'name' => 'Haridwar'],
				['slug' => 'ranchi-packers-movers-jharkhand', 'name' => 'Ranchi'],
				['slug' => 'jamshedpur-packers-movers-jharkhand', 'name' => 'Jamshedpur'],
				['slug' => 'bhubaneswar-packers-movers-odisha', 'name' => 'Bhubaneswar'],
				['slug' => 'cuttack-packers-movers-odisha', 'name' => 'Cuttack'],
				['slug' => 'patna-packers-movers-bihar', 'name' => 'Patna'],
				['slug' => 'gaya-packers-movers-bihar', 'name' => 'Gaya'],
				['slug' => 'guwahati-packers-movers-assam', 'name' => 'Guwahati'],
				['slug' => 'shillong-packers-movers-meghalaya', 'name' => 'Shillong'],
				['slug' => 'kohima-packers-movers-nagaland', 'name' => 'Kohima'],
				['slug' => 'imphal-packers-movers-manipur', 'name' => 'Imphal'],
				['slug' => 'aizawl-packers-movers-mizoram', 'name' => 'Aizawl'],
				['slug' => 'agartala-packers-movers-tripura', 'name' => 'Agartala'],
				['slug' => 'itanagar-packers-movers-arunachal-pradesh', 'name' => 'Itanagar'],
				['slug' => 'thiruvananthapuram-packers-movers-kerala', 'name' => 'Thiruvananthapuram'],
				['slug' => 'kochi-packers-movers-kerala', 'name' => 'Kochi'],
				['slug' => 'coimbatore-packers-movers-tamil-nadu', 'name' => 'Coimbatore'],
				['slug' => 'madurai-packers-movers-tamil-nadu', 'name' => 'Madurai'],
				['slug' => 'trichy-packers-movers-tamil-nadu', 'name' => 'Trichy'],
				['slug' => 'salem-packers-movers-tamil-nadu', 'name' => 'Salem']
			];
			?>
			<div class="row vp_locations">
				<?php
				$chunks = array_chunk($topCities, ceil(count($topCities) / 4));
				foreach ($chunks as $cityGroup):
					?>
					<div class="col-lg-3 mt-3">
						<ul>
							<?php foreach ($cityGroup as $city): ?>
								<li>
									<a href="<?= site_url($city['slug']) ?>">
										Packers and Movers in <?= $city['name'] ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="col-lg-12 copyriight_block ptb-20 mt-20 d-flex align-items-center justify-content-between">

				<p class="mb-0">
					&copy; 2003-<?= date('Y') ?> Copyright <span><?= ($company3) ?></span>. All Rights Reserved
				</p>

				<ul class="footer-links d-flex mb-0 list-unstyled">
					<li class="ms-3">
						<a class="text-white fst-italic" href="<?= site_url("privacy-and-policy") ?>">Privacy Policy
							|</a>
					</li>
					<li class="ms-3">
						<a class="text-white fst-italic" href="<?= site_url("terms-and-conditions") ?>">Terms &
							Conditions |</a>
					</li>
					<li class="ms-3">
						<a class="text-white fst-italic" href="<?= site_url("disclaimer") ?>">Disclaimer |</a>
					</li>
					<li class="ms-3">
						<a class="text-white fst-italic" href="<?= site_url("refund-policy") ?>">Refund Policy</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</footer>

<!-- AOS Animation JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
	AOS.init({
		duration: 1000,
		once: true
	});
</script>

<script>
	function myFunction(x){x.classList.toggle("change");}$(function(){$("div[data-toggle=collapse]").click(function(){$(this).children('span').toggleClass("fa-chevron-down fa-chevron-up");});});$(document).ready(function(){$(".toggle_container").click(function(){$(".menu_design1").slideToggle();});});
</script>
<script>
	document.querySelectorAll(".faq-question").forEach(button=>{button.addEventListener("click",()=>{const faqItem=button.parentElement;const icon=button.querySelector(".faq-icon");faqItem.classList.toggle("active");icon.textContent=faqItem.classList.contains("active")?"−":"+";document.querySelectorAll(".faq-item").forEach(item=>{if(item!==faqItem){item.classList.remove("active");item.querySelector(".faq-icon").textContent="+";}});});});
</script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
<script>
	Fancybox.bind("[data-fancybox='gallery']", {
		Thumbs: false,
		Toolbar: {
			display: [
				"close"
			],
		},
	});
</script>
<!-- Meta Pixel Code -->
  <script>
    !function (f, b, e, v, n, t, s) {
      if (f.fbq) return; n = f.fbq = function () {
        n.callMethod ?
        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
      };
      if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
      n.queue = []; t = b.createElement(e); t.async = !0;
      t.src = v; s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
      'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '2047003129174526');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=2047003129174526&ev=PageView&noscript=1" /></noscript>
  <!-- End Meta Pixel Code -->
</body>

</html>