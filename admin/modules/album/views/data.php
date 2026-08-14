<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search albums…">
		</div>
		<span class="sa-badge sa-badge--muted" ng-if="albums.length">{{albums.length}} albums</span>
	</div>

	<div class="table-data" ng-if="albums.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th>Title</th>
					<th>Description</th>
					<th class="sa-cell-nowrap" style="width:96px">Action</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="z in albums | filter: search_text | itemsPerPage: 5" pagination-id="album">
					<td>{{z.title}}</td>
					<td><span class="sa-cell-clamp">{{htmlToPlaintext(z.description)}}</span></td>
					<td class="sa-cell-nowrap">
						<span class="sa-row-actions">
							<a href="javascript:void(0)" class="sa-row-btn" title="Edit album"
							   ng-click="update_call(z)" data-toggle="modal" data-target=".bs-example-modal-sm">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="javascript:void(0)" class="sa-row-btn sa-row-btn--danger" title="Delete album"
							   ng-click="delete_data(z.album_id)">
								<i class="fa fa-trash"></i>
							</a>
						</span>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!albums.length">
		<i class="fa fa-folder-open-o"></i>
		<h4>No albums yet</h4>
		<p>Create an album to group photos in the gallery.</p>
	</div>

	<div class="sa-card-foot" ng-if="albums.length">
		<dir-pagination-controls boundary-links="true" pagination-id="album"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="<?= site_url('app/pagination') ?>"></dir-pagination-controls>
	</div>
</div>
