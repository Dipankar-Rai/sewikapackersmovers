<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Reviews</li>
		</ol>
		<h1 class="sa-page-title">Reviews</h1>
		<p class="sa-page-sub">
			Customer reviews shown on the website. Set a review to <em>Hidden</em> to take it down.
		</p>
	</div>
	<div class="sa-page-actions">
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} total</span>
	</div>
</div>

<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search reviews…">
		</div>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th class="sa-cell-nowrap">ID</th>
					<th>Reviewer</th>
					<th class="sa-cell-nowrap">Rating</th>
					<th>Comment</th>
					<th class="sa-cell-nowrap">Posted on</th>
					<th class="sa-cell-nowrap">Status</th>
					<th class="sa-cell-nowrap">Visibility</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 10">

					<td class="sa-muted">{{y.r_id}}</td>

					<td>
						<span class="sa-cell-name">{{y.name}}</span>
						<span class="sa-cell-meta">{{y.email}}</span>
					</td>

					<td ng-class="y.stars > 3 ? 'success' : (y.stars == 3 ? 'warning' : 'danger')"
						class="sa-cell-nowrap">
						{{y.stars}}/5
					</td>

					<td>
						<span class="sa-cell-clamp">{{y.r_desc}}</span>
						<img ng-if="y.img" class="sa-cell-thumb"
							 ng-src="<?= base_url('assets/uploads/reviewimg/thumb') ?>/{{y.img}}"
							 alt="">
					</td>

					<td class="sa-cell-nowrap sa-muted">{{y.posted_date}}</td>

					<td class="sa-cell-nowrap">
						<span class="sa-badge sa-badge--dot"
							  ng-class="y.status == '1' ? 'sa-badge--success' : 'sa-badge--muted'">
							{{y.status == '1' ? 'Live' : 'Hidden'}}
						</span>
					</td>

					<td class="sa-cell-nowrap">
						<select class="form-control input-sm" ng-model="y.status"
								ng-change="update(y.r_id, y.status)"
								aria-label="Review visibility">
							<option value="1">Show on site</option>
							<option value="0">Hide</option>
						</select>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-star-o"></i>
		<h4>No reviews yet</h4>
		<p>Reviews submitted from the website will appear here for approval.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
