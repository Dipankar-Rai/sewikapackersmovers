<?php
/**
 * Offers — editor on the left, live offers on the right.
 *
 * The trailing <style> block restyled every radio input in the panel to a
 * light-blue custom control; this screen has no radios, so it only affected
 * other screens. Removed along with the label-column grid.
 */
?>
<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Offers</li>
		</ol>
		<h1 class="sa-page-title">Offers</h1>
		<p class="sa-page-sub">Promotions shown to visitors on the website.</p>
	</div>
</div>

<div class="row">

	<div class="col-md-5">
		<div class="sa-card">
			<div class="sa-card-head">
				<div>
					<h3 class="sa-card-title">{{x.id ? 'Edit offer' : 'New offer'}}</h3>
					<p class="sa-card-sub">The offer stops showing after its end date.</p>
				</div>
			</div>

			<div class="sa-card-body">
				<form name="form1" id="form1" method="post" action="" autocomplete="off">
					<input name="id" ng-model="x.id" hidden>
					<input name="date" ng-model="x.date" hidden>

					<div class="form-group">
						<label for="offer-title">Title</label>
						<input id="offer-title" type="text" name="title" class="form-control"
							   ng-model="x.title" placeholder="e.g. 15% off inter-city moves">
					</div>

					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="DOB2">Offer ends</label>
								<input id="DOB2" name="end_date" class="form-control" ng-model="x.end_date">
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="offer-code">Promo code</label>
								<input id="offer-code" type="text" name="code" class="form-control"
									   ng-model="x.code" placeholder="SEWIKA15">
							</div>
						</div>
					</div>

					<div class="form-group">
						<label>Description</label>
						<summernote config="options" ng-model="x.details"></summernote>
						<textarea name="details" ng-model="x.details" hidden></textarea>
					</div>

					<div class="form-group">
						<label for="offer-image">Image</label>
						<input type="file" name="image" id="offer-image">
						<input ng-model="x.image" name="old_image" hidden>
					</div>

					<div class="sa-thumb-preview" ng-show="x.image">
						<img src="<?= base_url('assets/uploads/offers/thumb') ?>/{{x.image}}" alt="Current offer image">
						<span class="sa-muted">Current image</span>
					</div>

					<div id="webprogress" style="display: none">
						<img src="<?= base_url() ?>assets/images/progress/load1.gif" alt="Saving">
					</div>

					<div class="sa-form-actions">
						<button type="submit" id="submitbtn" accesskey="s" ng-click="save_data(x)" class="btn btn-info">
							<i class="fa fa-check"></i> Save offer
						</button>
						<a class="btn btn-default" accesskey="c" ng-click="filter_new()">Clear</a>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="col-md-7">
		<?php include 'data.php'; ?>
	</div>
</div>
