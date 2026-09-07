<?php
/**
 * Bookings — quote requests submitted from the website.
 *
 * Two fixes beyond the restyle:
 *  - the route bound {{y.mfrom}}/{{y.mto}}, but `bookings` stores mfcity/mtcity,
 *    so the "from - to" line rendered blank on every card;
 *  - the view injected `#hoeapp-wrapper { background:#fff }`, a global rule that
 *    followed you to every other screen once bookings had been opened.
 */
?>
<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Bookings</li>
		</ol>
		<h1 class="sa-page-title">Bookings</h1>
		<p class="sa-page-sub">Quote requests submitted through the website, newest first.</p>
	</div>
	<div class="sa-page-actions">
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} total</span>
	</div>
</div>

<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search name, phone or city…">
		</div>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th class="sa-cell-nowrap" style="width:64px">Ref</th>
					<th>Customer</th>
					<th>Route</th>
					<th class="sa-cell-nowrap">Phone</th>
					<th>Message</th>
					<th class="sa-cell-nowrap">Received</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 15" pagination-id="booking">

					<td class="sa-cell-nowrap"><span class="sa-muted">#{{y.id}}</span></td>

					<td>
						<span class="sa-cell-name">{{y.name || '—'}}</span>
						<span class="sa-cell-meta" ng-if="y.email">
							<a class="sa-cell-link" href="mailto:{{y.email}}">{{y.email}}</a>
						</span>
					</td>

					<td class="sa-cell-nowrap">
						<span class="sa-route">
							<span class="sa-route-from">{{y.mfcity || '—'}}</span>
							<i class="fa fa-long-arrow-right"></i>
							<span class="sa-route-to">{{y.mtcity || '—'}}</span>
						</span>
					</td>

					<td class="sa-cell-nowrap">
						<a class="sa-cell-link" ng-if="y.phone" href="tel:{{y.phone}}">
							<i class="fa fa-phone"></i> {{y.phone}}
						</a>
						<span ng-if="!y.phone" class="sa-muted">—</span>
					</td>

					<td><span class="sa-cell-clamp">{{y.msg || '—'}}</span></td>

					<td class="sa-cell-nowrap">
						<span class="sa-cell-name">{{y.received | date:'d MMM y'}}</span>
						<span class="sa-cell-meta">{{y.received | date:'h:mm a'}}</span>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-calendar-o"></i>
		<h4>No bookings yet</h4>
		<p>Quote requests from the website booking form will appear here.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="booking"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
