<?php
/**
 * Blog list. Included by form.php.
 *
 * The old version wrapped a <td> in a <div class="col-sm-3">, which is invalid
 * inside a table row — browsers hoisted the div out and the image column drifted.
 */
?>
<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search posts…">
		</div>
		<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} posts</span>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th style="width:76px">Cover</th>
					<th>Title</th>
					<th class="sa-cell-nowrap">Published</th>
					<th class="sa-cell-nowrap">Author</th>
					<th class="sa-cell-nowrap" style="width:96px">Action</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="y in datadb | filter: search_text | itemsPerPage: 8" pagination-id="blog">

					<td>
						<img ng-if="y.image" class="sa-list-thumb"
							 ng-src="<?= base_url() ?>assets/uploads/blog/thumb/{{y.image}}" alt="">
						<span ng-if="!y.image" class="sa-list-thumb sa-list-thumb--empty">
							<i class="fa fa-picture-o"></i>
						</span>
					</td>

					<td><span class="sa-cell-clamp">{{y.title}}</span></td>

					<td class="sa-cell-nowrap sa-muted">
						{{y.date}}<br><small>{{y.time}}</small>
					</td>

					<td class="sa-cell-nowrap">{{y.author || '—'}}</td>

					<td class="sa-cell-nowrap">
						<span class="sa-row-actions">
							<a href="javascript:void(0)" class="sa-row-btn" title="Edit post"
							   ng-click="update_call(y)" data-toggle="modal" data-target=".bs-example-modal-sm">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="javascript:void(0)" class="sa-row-btn sa-row-btn--danger" title="Delete post"
							   ng-click="delete_data(y.b_id)">
								<i class="fa fa-trash"></i>
							</a>
						</span>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-newspaper-o"></i>
		<h4>No posts yet</h4>
		<p>Write your first post using the editor on the left.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="blog"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>
