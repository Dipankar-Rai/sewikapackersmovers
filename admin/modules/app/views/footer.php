        </div>

    </div>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->

    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="<?=base_url()?>assets/admin/js/jquery.min.js"></script>
    <script src="<?=base_url("assets")?>/admin/js/bootstrap.min.js"></script>
    <script src="<?=base_url("assets")?>/admin/js/hoe.js"></script>
    <?php if ($this->session->userdata('username')):?>
    	<script src="<?=base_url()?>assets/js/ng/angular.min2.js"></script>
    	<script src="<?=base_url()?>assets/js/ng/angular-ui-router.min.js"></script>
    	<script src="<?=base_url()?>assets/js/ng/dirPagination.js"></script>
    	<script src="<?=base_url()?>assets/js/ng/ui-bootstrap-tpls.js"></script>
    	<script src="<?=base_url()?>assets/admin/editor/summernote.min.js"></script>
    	<script src="<?=base_url()?>assets/js/ng/angular-summernote.min.js"></script>
    	<script src="<?=base_url("assets/js/jquery.form.js")?>"></script>
    	<script src="<?=base_url("assets/js/ng/custom.js")?>"></script>
    	<script src="<?=base_url("assets/admin/datepicker/bootstrap-datetimepicker.min.js")?>"></script>
    	<script src="<?=site_url('app/app_main')?>"></script>
    	<script src="<?=base_url("assets/admin/js/message.js")?>"></script>
	<?php endif;?>

	<script>
	/* Sewika admin — shell behaviour.

	   Two gaps in the stock theme are closed here:

	   1. hoe.js only marks a menu item active on click, so a reload or a
	      pasted URL left the rail with nothing highlighted.
	   2. Its rail toggle was a pair of overlapping pseudo-elements with no
	      real hit area. header.php now renders one #sidebtn button; this
	      reproduces hoe.js's own toggle contract against it — collapse to an
	      icon rail on desktop/tablet, slide an off-canvas drawer on phones —
	      using the same classes so nothing else in the theme is surprised. */
	(function ($) {
		'use strict';
		if (!$) { return; }

		var PHONE_MAX = 767; // hoe.js switches to hoe-device-type="phone" below 768

		var $wrapper   = $('#hoeapp-wrapper'),
		    $collapsed = $('#hoe-header, #hoeapp-container'),
		    $toggle    = $('#sidebtn');

		function isPhone() {
			return $(window).width() <= PHONE_MAX;
		}

		function syncActiveItem() {
			var route = (window.location.hash || '#/home').split('?')[0].replace(/\/+$/, '');
			if (route === '' || route === '#') { route = '#/home'; }

			var $items = $('#hoe-left-panel .panel-list > li');
			$items.removeClass('sa-active active');

			$items.children('a').filter(function () {
				return ($(this).attr('href') || '').replace(/\/+$/, '') === route;
			}).first().parent().addClass('sa-active');
		}

		function syncToggleState() {
			var expanded = isPhone()
				? !$wrapper.hasClass('hoe-hide-lpanel')
				: !$collapsed.hasClass('hoe-minimized-lpanel');
			$toggle.attr('aria-expanded', expanded ? 'true' : 'false');
		}

		function closeDrawer() {
			$wrapper.addClass('hoe-hide-lpanel');
			syncToggleState();
		}

		$(function () {
			syncActiveItem();

			/* Phones start closed; wider screens start with the rail showing. */
			$wrapper.toggleClass('hoe-hide-lpanel', isPhone());
			syncToggleState();

			$toggle.on('click', function (e) {
				e.preventDefault();

				if (isPhone()) {
					$wrapper.toggleClass('hoe-hide-lpanel');
				} else {
					$collapsed.toggleClass('hoe-minimized-lpanel');
					/* hoe.js reads this attribute on resize to decide whether to
					   restore the collapsed rail, so keep it in step. */
					$('body').attr('hoe-navigation-type',
						$collapsed.hasClass('hoe-minimized-lpanel') ? 'vertical-compact' : 'vertical');
				}
				syncToggleState();
			});

			/* Tapping a menu item on a phone should reveal the page, not leave
			   the drawer sitting on top of it. */
			$('#hoe-left-panel').on('click', '.panel-list > li > a', function () {
				if (isPhone()) { closeDrawer(); }
			});
			$('.sa-rail-scrim').on('click', closeDrawer);

			$(document).on('keydown', function (e) {
				if (e.which === 27 && isPhone()) { closeDrawer(); }
			});
		});

		$(window).on('hashchange', syncActiveItem);
		$(window).on('resize', syncToggleState);
	})(window.jQuery);
	</script>
</body>
</html>
