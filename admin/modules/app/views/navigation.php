<?php
/**
 * Admin shell — left navigation rail.
 *
 * The menu was a flat 11-item list. It is grouped here by what the item is
 * for — enquiries first, since that is what the panel is opened for daily,
 * then operations, then content. Grouping is presentational only; every
 * href and route name is unchanged.
 *
 * Note: the <aside> previously carried an inline `height:50px; overflow:scroll`
 * that clipped the whole menu to a single row. It is gone.
 */
$admin_name = $this->session->userdata('name');
?>
<div id="hoeapp-container" hoe-lpanel-effect="default">
	<aside id="hoe-left-panel" hoe-position-type="absolute">

		<div class="profile-box sa-profile">
			<a href="#/home">
				<span class="sa-profile-greet">Signed in</span>
				<span class="sa-profile-name"><?= html_escape($admin_name ?: 'Administrator') ?></span>
				<span class="sa-profile-role"><i class="fa fa-shield"></i> Administrator</span>
			</a>
		</div>

		<ul class="nav panel-list">

			<li class="sa-nav-group-label">Overview</li>

			<li><a accesskey="h" href="#/home"><i class="fa fa-th-large"></i><span
						class="menu-text">Dashboard</span><span class="selected"></span></a></li>

			<li class="sa-nav-group-label">Enquiries</li>

			<li class="sidepadding"><a href="#/booking"><i class="fa fa-calendar-check-o"></i><span
						class="menu-text">Bookings</span><span class="selected"></span></a></li>
			<li class="sidepadding"><a href="#/contact"><i class="fa fa-envelope-o"></i><span
						class="menu-text">Contacts</span><span class="selected"></span></a></li>
			<li class="sidepadding"><a href="#/newsletter"><i class="fa fa-paper-plane-o"></i><span
						class="menu-text">Newsletter</span><span class="selected"></span></a></li>

			<li class="sa-nav-group-label">Operations</li>

			<li class="sidepadding"><a href="#/ship_main"><i class="fa fa-truck"></i><span
						class="menu-text">Shipment Orders</span><span class="selected"></span></a></li>
			<li class="sidepadding"><a href="#/ship_tracking"><i class="fa fa-location-arrow"></i><span
						class="menu-text">Shipment Tracking</span><span class="selected"></span></a></li>

			<li class="sa-nav-group-label">Content</li>

			<li class="sidepadding"><a href="#/blog"><i class="fa fa-newspaper-o"></i><span
						class="menu-text">Blog</span><span class="selected"></span></a></li>
			<li class="sidepadding"><a href="#/reviews"><i class="fa fa-star-o"></i><span
						class="menu-text">Reviews</span><span class="selected"></span></a></li>
			<li class="sidepadding"><a href="#/offers"><i class="fa fa-tags"></i><span
						class="menu-text">Offers</span><span class="selected"></span></a></li>
			<li class="sidepadding"><a href="#/gallery"><i class="fa fa-picture-o"></i><span
						class="menu-text">Gallery</span><span class="selected"></span></a></li>
			<li class="sidepadding"><a href="#/city"><i class="fa fa-map-o"></i><span
						class="menu-text">Cities</span><span class="selected"></span></a></li>

			<li class="sa-nav-group-label">System</li>

			<li class="sidepadding"><a href="#/logs"><i class="fa fa-history"></i><span
						class="menu-text">Activity Logs</span><span class="selected"></span></a></li>
		</ul>

		<div class="sa-rail-foot">
			<a href="<?= base_url() ?>" target="_blank" rel="noopener">
				<i class="fa fa-external-link"></i> View live site
			</a>
			<span class="sa-rail-version">Sewika Packers and Movers</span>
		</div>
	</aside>

	<?php /* Scrim behind the off-canvas drawer on phones. Inert on wider screens. */ ?>
	<div class="sa-rail-scrim" hidden></div>

	<section id="main-content">
