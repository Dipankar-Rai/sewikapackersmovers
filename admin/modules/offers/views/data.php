<?php
/**
 * Offers list. Included by form.php.
 *
 * As with blog and city, the image cell was a <td> wrapped in a grid <div>,
 * which is invalid inside <tr>; and .table was nested inside .table-responsive
 * that itself carried .table, so the grid classes fought each other.
 */
?>
<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search offers…">
		</div>
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} offers</span>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th style="width:70px">Image</th>
					<th>Title</th>
					<th class="sa-cell-nowrap">Ends</th>
					<th class="sa-cell-nowrap" style="width:96px">Action</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 8" pagination-id="offers">

					<td>
						<img ng-if="y.image" class="sa-list-thumb"
							 ng-src="<?= base_url() ?>assets/uploads/offers/thumb/{{y.image}}" alt="">
						<span ng-if="!y.image" class="sa-list-thumb sa-list-thumb--empty">
							<i class="fa fa-tags"></i>
						</span>
					</td>

					<td><span class="sa-cell-clamp">{{y.title}}</span></td>

					<td class="sa-cell-nowrap sa-muted">{{y.end_date || '—'}}</td>

					<td class="sa-cell-nowrap">
						<span class="sa-row-actions">
							<a href="javascript:void(0)" class="sa-row-btn" title="Edit offer"
							   ng-click="update_call(y)" data-toggle="modal" data-target=".bs-example-modal-sm">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="javascript:void(0)" class="sa-row-btn sa-row-btn--danger" title="Delete offer"
							   ng-click="delete_data(y.id)">
								<i class="fa fa-trash"></i>
							</a>
						</span>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-tags"></i>
		<h4>No offers running</h4>
		<p>Publish an offer to show a promotion on the website.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="offers"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
