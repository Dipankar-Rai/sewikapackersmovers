<?php
/**
 * City pages — editor on the left, existing cities on the right.
 *
 * The state list is unchanged; the form is stacked rather than split across
 * .col-sm-2 / .col-sm-10 label columns, and the status checkbox is a real
 * labelled toggle instead of a bare box with a stray .form-check style block.
 */
$states = array(
    'Andhra Pradesh', 'Andaman and Nicobar Islands', 'Arunachal Pradesh', 'Assam',
    'Bihar', 'Chandigarh', 'Chhattisgarh', 'Dadar and Nagar Haveli', 'Daman and Diu',
    'Delhi', 'Lakshadweep', 'Puducherry', 'Goa', 'Gujarat', 'Haryana',
    'Himachal Pradesh', 'Jammu and Kashmir', 'Jharkhand', 'Karnataka', 'Kerala',
    'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland',
    'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura',
    'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
);
?>
<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Cities</li>
		</ol>
		<h1 class="sa-page-title">City pages</h1>
		<p class="sa-page-sub">Location landing pages, one per city you serve.</p>
	</div>
</div>

<div class="row">

	<div class="col-md-5">
		<div class="sa-card">
			<div class="sa-card-head">
				<div>
					<h3 class="sa-card-title">{{x.c_id ? 'Edit city' : 'Add a city'}}</h3>
					<p class="sa-card-sub">This content appears on the city landing page.</p>
				</div>
			</div>

			<div class="sa-card-body">
				<form name="form1" id="form1" method="post" action="" autocomplete="off">
					<input name="c_id" ng-model="x.c_id" hidden>

					<div class="form-group">
						<label for="city-state">State</label>
						<select id="city-state" name="state" class="form-control" ng-model="x.state">
							<option value="">— Select a state —</option>
							<?php foreach ($states as $state): ?>
								<option><?= $state ?></option>
							<?php endforeach ?>
						</select>
					</div>

					<div class="form-group">
						<label for="city-name">City</label>
						<input id="city-name" name="city" class="form-control" ng-model="x.city"
							   placeholder="e.g. Gurugram" required autofocus ng-keyup="urlgenerator()">
					</div>

					<div class="form-group">
						<label for="city-title">Page title</label>
						<input id="city-title" name="title" class="form-control" ng-model="x.title"
							   placeholder="Packers and Movers in …" required>
					</div>

					<div class="form-group">
						<label>Page content</label>
						<summernote config="options" ng-model="x.content"></summernote>
						<textarea name="content" class="form-control" ng-model="x.content" style="display:none"></textarea>
					</div>

					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="city-phone">Phone</label>
								<input id="city-phone" name="phone" class="form-control" ng-model="x.phone">
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="city-phone2">Alternate phone</label>
								<input id="city-phone2" name="phone2" class="form-control" ng-model="x.phone2">
							</div>
						</div>
					</div>

					<div class="form-group">
						<label for="city-whatsapp">WhatsApp</label>
						<input id="city-whatsapp" name="whatsapp" class="form-control" ng-model="x.whatsapp">
					</div>

					<div class="form-group">
						<label class="sa-check">
							<input type="checkbox" name="status" ng-model="x.status"
								   ng-true-value="'1'" ng-false-value="'0'">
							<span>Show this city page on the website</span>
						</label>
					</div>

					<div class="form-group">
						<label for="city-image">Banner image</label>
						<input type="file" name="image" id="city-image">
						<input ng-model="x.image" name="old_image" hidden>
						<p class="help-block">Shown across the top of the city page.</p>
					</div>

					<div class="sa-thumb-preview" ng-show="x.image">
						<img src="<?= base_url('files/citybanner') ?>/{{x.image}}" alt="Current banner">
						<span class="sa-muted">Current banner</span>
					</div>

					<div id="webprogress" style="display: none">
						<img src="<?= base_url() ?>assets/images/progress/load1.gif" alt="Saving">
					</div>

					<div class="sa-form-actions">
						<button type="submit" id="submitbtn" accesskey="s" ng-click="save_data(x)"
								class="btn btn-info" ng-disabled="form1.$invalid">
							<i class="fa fa-check"></i> Save city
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
