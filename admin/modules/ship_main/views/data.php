<?php
/**
 * Shipment orders list. Included by form.php.
 *
 * The first cell was a <th>, which made the browser treat it as a row header
 * and render it bold-centred out of step with the rest of the row.
 */
?>
<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search L.R. no, customer or tracking ID…">
		</div>
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} orders</span>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th class="sa-cell-nowrap">L.R. no</th>
					<th>Customer</th>
					<th class="sa-cell-nowrap">Tracking ID</th>
					<th>Route</th>
					<th class="sa-cell-nowrap">Type</th>
					<th class="sa-cell-nowrap">Booked</th>
					<th class="sa-cell-nowrap">Expected</th>
					<th class="sa-cell-nowrap" style="width:96px">Action</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 10" pagination-id="ship_main">

					<td class="sa-cell-nowrap sa-mono">{{y.lr_no}}</td>
					<td><span class="sa-cell-name">{{y.c_name}}</span></td>
					<td class="sa-cell-nowrap sa-mono">{{y.tracking_id}}</td>

					<td class="sa-cell-nowrap">
						<span class="sa-route">
							<span class="sa-route-from">{{y.ship_from || '—'}}</span>
							<i class="fa fa-long-arrow-right"></i>
							<span class="sa-route-to">{{y.ship_to || '—'}}</span>
						</span>
					</td>

					<td class="sa-cell-nowrap">
						<span class="sa-badge sa-badge--navy" ng-if="y.ship_type">{{y.ship_type}}</span>
						<span ng-if="!y.ship_type" class="sa-muted">—</span>
					</td>

					<td class="sa-cell-nowrap sa-muted">{{y.date}}</td>
					<td class="sa-cell-nowrap sa-muted">{{y.ex_del_date}}</td>

					<td class="sa-cell-nowrap">
						<span class="sa-row-actions">
							<a href="javascript:void(0)" class="sa-row-btn" title="Edit order"
							   ng-click="update_call(y)" data-toggle="modal" data-target=".bs-example-modal-sm">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="javascript:void(0)" class="sa-row-btn sa-row-btn--danger" title="Delete order"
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
		<i class="fa fa-truck"></i>
		<h4>No shipment orders</h4>
		<p>Create an order using the form to start tracking a consignment.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="ship_main"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
