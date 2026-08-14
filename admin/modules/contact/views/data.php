<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Contacts</li>
		</ol>
		<h1 class="sa-page-title">Contact enquiries</h1>
		<p class="sa-page-sub">Messages submitted through the website contact form, newest first.</p>
	</div>
	<div class="sa-page-actions">
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} total</span>
	</div>
</div>

<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search name, email or message…">
		</div>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th>Contact</th>
					<th class="sa-cell-nowrap">Phone</th>
					<th class="sa-cell-nowrap">Category</th>
					<th>Message</th>
					<th class="sa-cell-nowrap">Received</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 20" pagination-id="contact">

					<td>
						<span class="sa-cell-name">{{y.name || '—'}}</span>
						<span class="sa-cell-meta" ng-if="y.email">
							<a class="sa-cell-link" href="mailto:{{y.email}}">{{y.email}}</a>
						</span>
					</td>

					<td class="sa-cell-nowrap">
						<a class="sa-cell-link" ng-if="y.phone" href="tel:{{y.phone}}">
							<i class="fa fa-phone"></i> {{y.phone}}
						</a>
						<span ng-if="!y.phone" class="sa-muted">—</span>
					</td>

					<td class="sa-cell-nowrap">
						<span class="sa-badge sa-badge--navy" ng-if="y.category">{{y.category}}</span>
						<span ng-if="!y.category" class="sa-muted">—</span>
					</td>

					<td><span class="sa-cell-clamp">{{y.message || '—'}}</span></td>

					<td class="sa-cell-nowrap sa-muted">{{y.timestamp}}</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-envelope-o"></i>
		<h4>No enquiries yet</h4>
		<p>Messages from the website contact form will appear here.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="contact"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
