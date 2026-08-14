<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Newsletter</li>
		</ol>
		<h1 class="sa-page-title">Newsletter subscribers</h1>
		<p class="sa-page-sub">Email addresses collected from the website signup form.</p>
	</div>
	<div class="sa-page-actions">
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} subscribers</span>
	</div>
</div>

<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search email…">
		</div>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th>Email</th>
					<th class="sa-cell-nowrap">Subscribed</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 20" pagination-id="newsletter">
					<td><a class="sa-cell-link" href="mailto:{{y.email}}">{{y.email}}</a></td>
					<td class="sa-cell-nowrap sa-muted">{{y.timestamp}}</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-paper-plane-o"></i>
		<h4>No subscribers yet</h4>
		<p>Visitors who sign up through the website footer will appear here.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="newsletter"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
