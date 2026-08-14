<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Gallery</li>
		</ol>
		<h1 class="sa-page-title">Gallery</h1>
		<p class="sa-page-sub">Photos shown on the website, grouped into albums.</p>
	</div>
</div>

<div class="row">

	<!-- Upload ----------------------------------------------------------- -->
	<div class="col-md-4 col-lg-3">
		<div class="sa-card">
			<div class="sa-card-head">
				<h3 class="sa-card-title">Upload a photo</h3>
			</div>

			<div class="sa-card-body">
				<form name="form" id="form" method="post" action="">
					<div id="validation"></div>

					<div class="form-group">
						<label for="album_id">Album</label>
						<div class="sa-select-add">
							<?php /* ng-init selects the default album so the control does not
									  open on Angular's blank "unknown option" placeholder. */ ?>
							<select id="album_id" ng-model="x.album_id" name="album_id"
									ng-init="x.album_id = x.album_id || '0|0'"
									class="form-control" ng-focus="refresh_albums()">
								<option value="0|0">Default gallery</option>
								<option ng-repeat="a in albums" value="{{a.album_id}}|{{a.title}} ">{{a.title}}</option>
							</select>
							<button type="button" class="sa-icon-btn" data-toggle="modal" data-target="#myModal"
									title="Manage albums">
								<i class="fa fa-plus"></i>
							</button>
						</div>
					</div>

					<div class="form-group">
						<label for="title">Image title</label>
						<input type="text" class="form-control" id="title" name="title"
							   ng-model="x.title" placeholder="Picture name" required>
					</div>

					<div class="form-group">
						<label for="file">Image</label>
						<input type="file" id="file" name="image" required>
						<p class="help-block">
							Upload resized images so pages load faster — around 720px wide is plenty.
						</p>
					</div>

					<button type="submit" ng-disabled="form.$invalid" class="btn btn-primary btn-block"
							id="btnsubmit" ng-click="insert_data()" accesskey="u">
						<i class="fa fa-upload"></i> Upload
					</button>

					<div id="result"></div>
					<div id="webprogress" style="display: none">
						<img src="<?= base_url('assets/images/progress/load1.gif') ?>" class="img-responsive" alt="Uploading">
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Library ---------------------------------------------------------- -->
	<div class="col-md-8 col-lg-9 gallery">
		<div class="sa-card">
			<div class="sa-card-head">
				<div class="input-group custom_addon sa-mb-0">
					<div class="input-group-addon"><i class="fa fa-search"></i></div>
					<input type="text" ng-model="search_text" placeholder="Search photos…">
				</div>
				<span class="sa-badge sa-badge--muted" ng-if="datadb.length">{{datadb.length}} photos</span>
			</div>

			<div class="sa-card-body">
				<div class="list-group-horizontal">
					<a href="javascript:void(0)" ng-click="filter_image(0)" class="list-group-item">All</a>
					<a href="javascript:void(0)" ng-repeat="sort in albums" ng-model="sort.title"
					   ng-click="filter_image(sort.title)" class="list-group-item">{{sort.title}}</a>
				</div>

				<div class="sa-gallery-grid" ng-if="datadb.length">
					<div class="gallery_delete"
						 dir-paginate="x in datadb | filter: search_text | itemsPerPage: 12"
						 pagination-id="gallery">
						<img ng-src="<?= base_url('assets/uploads/gallery/thumb') ?>/{{x.image}}" alt="{{x.title}}">
						<label title="{{x.title}}">{{x.title}}</label>
						<a href="javascript:void(0)" ng-click="delete_data(x)" class="delete" title="Delete photo">
							<i class="fa fa-trash"></i>
						</a>
					</div>
				</div>

				<div class="sa-empty" ng-if="!datadb.length">
					<i class="fa fa-picture-o"></i>
					<h4>No photos yet</h4>
					<p>Upload your first image using the form on the left.</p>
				</div>
			</div>

			<div class="sa-card-foot" ng-if="datadb.length">
				<dir-pagination-controls boundary-links="true"
										 on-page-change="pageChangeHandler(newPageNumber)"
										 template-url="<?= site_url('app/pagination') ?>"
										 pagination-id="gallery"></dir-pagination-controls>
			</div>
		</div>
	</div>
</div>

<!-- Album manager ------------------------------------------------------- -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title" id="myModalLabel">Album manager</h4>
			</div>
			<div class="modal-body">
				<?php $this->load->view('album/form') ?>
			</div>
		</div>
	</div>
</div>
