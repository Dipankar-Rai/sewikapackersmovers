<?php
/**
 * City list. Included by form.php.
 *
 * Fixes carried with the restyle: the row used <th> for the first two cells
 * (making every row read as a header), and wrapped a <td> in a grid <div>,
 * which is invalid inside <tr> and pushed the image column out of the table.
 */
?>
<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search city or state…">
		</div>
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} cities</span>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th style="width:70px">Banner</th>
					<th>City</th>
					<th>Title</th>
					<th class="sa-cell-nowrap">Contact</th>
					<th class="sa-cell-nowrap">Status</th>
					<th class="sa-cell-nowrap" style="width:96px">Action</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 10" pagination-id="city">

					<td>
						<img ng-if="y.image" class="sa-list-thumb"
							 ng-src="<?= base_url() ?>files/citybanner/{{y.image}}" alt="">
						<span ng-if="!y.image" class="sa-list-thumb sa-list-thumb--empty">
							<i class="fa fa-picture-o"></i>
						</span>
					</td>

					<td>
						<span class="sa-cell-name">{{y.city}}</span>
						<span class="sa-cell-meta">{{y.state}}</span>
					</td>

					<td><span class="sa-cell-clamp">{{y.title || '—'}}</span></td>

					<td class="sa-cell-nowrap">
						<a class="sa-cell-link" ng-if="y.phone" href="tel:{{y.phone}}">{{y.phone}}</a>
						<span ng-if="!y.phone" class="sa-muted">—</span>
						<span class="sa-cell-meta" ng-if="y.phone2">{{y.phone2}}</span>
						<span class="sa-cell-meta" ng-if="y.Whatsapp">
							<i class="fa fa-whatsapp"></i> {{y.Whatsapp}}
						</span>
					</td>

					<td class="sa-cell-nowrap">
						<span class="sa-badge sa-badge--dot"
							  ng-class="y.status == '1' ? 'sa-badge--success' : 'sa-badge--muted'">
							{{y.status == '1' ? 'Live' : 'Hidden'}}
						</span>
					</td>

					<td class="sa-cell-nowrap">
						<span class="sa-row-actions">
							<a href="javascript:void(0)" class="sa-row-btn" title="Edit city"
							   ng-click="update_call(y)" data-toggle="modal" data-target=".bs-example-modal-sm">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="javascript:void(0)" class="sa-row-btn sa-row-btn--danger" title="Delete city"
							   ng-click="delete_data(y.c_id)">
								<i class="fa fa-trash"></i>
							</a>
						</span>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-map-o"></i>
		<h4>No city pages yet</h4>
		<p>Add a city using the form to create a location landing page.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="city"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
