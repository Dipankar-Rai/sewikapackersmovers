<?php
/**
 * Blog — editor on the left, existing posts on the right.
 *
 * The editor was a run of .col-sm-2 / .col-sm-10 pairs with no grouping, so
 * every label sat on its own line at a different height from its field. It is
 * a stacked form now, which is what a single-column editor wants.
 */
?>
<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Blog</li>
		</ol>
		<h1 class="sa-page-title">Blog</h1>
		<p class="sa-page-sub">Write and manage the posts that appear on the website.</p>
	</div>
</div>

<div class="row">

	<!-- Editor ---------------------------------------------------------- -->
	<div class="col-md-5">
		<div class="sa-card">
			<div class="sa-card-head">
				<div>
					<h3 class="sa-card-title">{{x.b_id ? 'Edit post' : 'New post'}}</h3>
					<p class="sa-card-sub">Fields marked required must be filled before saving.</p>
				</div>
			</div>

			<div class="sa-card-body">
				<form name="form1" id="form1" method="post" action="" autocomplete="off">
					<input name="b_id" ng-model="x.b_id" hidden>

					<div class="form-group">
						<label for="blog-title">Title</label>
						<input id="blog-title" name="title" class="form-control"
							   ng-model="x.title" placeholder="Post headline" required>
					</div>

					<div class="form-group">
						<label>Description</label>
						<summernote config="options" ng-model="x.description"></summernote>
						<textarea name="description" ng-model="x.description" hidden></textarea>
					</div>

					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="DOB1">Date</label>
								<input id="DOB1" name="date" class="form-control"
									   ng-model="x.date" placeholder="YYYY-MM-DD" required>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="blog-time">Time</label>
								<input id="blog-time" name="time" class="form-control"
									   ng-model="x.time" placeholder="HH:MM" required>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label for="blog-author">Author</label>
						<input id="blog-author" name="author" class="form-control"
							   ng-model="x.author" placeholder="Who wrote this" required>
					</div>

					<div class="form-group">
						<label for="blog-tags">Tags / keywords</label>
						<input id="blog-tags" name="tags" class="form-control"
							   ng-model="x.tags" placeholder="packers, movers, delhi" required>
					</div>

					<div class="form-group" ng-if="x.url_type != '1'">
						<label for="blog-image">Cover image</label>
						<input type="file" id="blog-image" name="image">
						<input ng-model="x.image" name="old_image" hidden>
						<p class="help-block">
							Upload a resized image so pages stay fast — around 1200px wide is plenty.
						</p>
					</div>

					<div class="sa-thumb-preview" ng-show="x.image">
						<img src="<?= base_url('assets/uploads/blog/thumb') ?>/{{x.image}}" alt="Current cover image">
						<span class="sa-muted">Current image</span>
					</div>

					<div id="webprogress" style="display: none">
						<img src="<?= base_url() ?>assets/images/progress/load1.gif" alt="Saving">
					</div>

					<div class="sa-form-actions">
						<button type="submit" id="submitbtn" accesskey="s" ng-click="save_data(x)"
								class="btn btn-info" ng-disabled="form1.$invalid">
							<i class="fa fa-check"></i> Save post
						</button>
						<a class="btn btn-default" accesskey="c" ng-click="filter_new()">Clear</a>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Existing posts --------------------------------------------------- -->
	<div class="col-md-7">
		<?php include 'data.php'; ?>
	</div>
</div>
