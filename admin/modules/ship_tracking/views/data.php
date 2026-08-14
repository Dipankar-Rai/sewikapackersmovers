<?php
/**
 * Shipment tracking list. Included by form.php.
 *
 * The old version tinted whole rows solid orange / blue / green by status and
 * carried an inline <style> inside <tbody> that set every hovered row in the
 * panel to brown — a global rule, so it followed you to every other table
 * once this screen had been opened. Status is a badge now; rows stay legible.
 */
?>
<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search tracking ID or place…">
		</div>
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} updates</span>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th>Shipment</th>
					<th class="sa-cell-nowrap">Tracking ID</th>
					<th class="sa-cell-nowrap">Status</th>
					<th class="sa-cell-nowrap">Date</th>
					<th class="sa-cell-nowrap">Place</th>
					<th>Remarks</th>
					<th class="sa-cell-nowrap" style="width:96px">Action</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 10" pagination-id="ship_tracking">

					<td>
						<span class="sa-cell-name">{{y.c_name}}</span>
						<span class="sa-cell-meta" ng-if="y.gr_no">#{{y.gr_no}}</span>
					</td>

					<td class="sa-cell-nowrap sa-mono">{{y.tracking_id}}</td>

					<td class="sa-cell-nowrap">
						<span class="sa-badge sa-badge--dot" ng-class="{
								'sa-badge--muted':   y.type == '1',
								'sa-badge--warning': y.type == '2',
								'sa-badge--info':    y.type == '3',
								'sa-badge--success': y.type == '4'
							}">
							<span ng-if="y.type == '1'">Processing</span>
							<span ng-if="y.type == '2'">Picked up</span>
							<span ng-if="y.type == '3'">In transit</span>
							<span ng-if="y.type == '4'">Delivered</span>
						</span>
					</td>

					<td class="sa-cell-nowrap sa-muted">{{y.date}}</td>
					<td class="sa-cell-nowrap">{{y.place || '—'}}</td>
					<td><span class="sa-cell-clamp">{{y.remarks || '—'}}</span></td>

					<td class="sa-cell-nowrap">
						<span class="sa-row-actions">
							<a href="javascript:void(0)" class="sa-row-btn" title="Edit update"
							   ng-click="update_call(y)" data-toggle="modal" data-target=".bs-example-modal-sm">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="javascript:void(0)" class="sa-row-btn sa-row-btn--danger" title="Delete update"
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
		<i class="fa fa-location-arrow"></i>
		<h4>No tracking updates</h4>
		<p>Add an update against a shipment so customers can follow their move.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="ship_tracking"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
