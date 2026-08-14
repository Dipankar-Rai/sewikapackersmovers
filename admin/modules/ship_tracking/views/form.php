<?php
/**
 * Shipment tracking — add an update on the left, history on the right.
 *
 * An orphaned <tbody><tr>…</tr></tbody> block sat in the middle of this form,
 * a copy of the list markup left behind. A table row outside a table is
 * dropped by the parser and its cell text spilled into the form, so it is gone.
 */
?>
<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Shipment tracking</li>
		</ol>
		<h1 class="sa-page-title">Shipment tracking</h1>
		<p class="sa-page-sub">Post an update against a shipment so customers can follow their move.</p>
	</div>
</div>

<div class="row">

	<div class="col-md-5">
		<div class="sa-card">
			<div class="sa-card-head">
				<div>
					<h3 class="sa-card-title">{{x.id ? 'Edit update' : 'New update'}}</h3>
					<p class="sa-card-sub">Each update appears on the public tracking page.</p>
				</div>
			</div>

			<div class="sa-card-body">
				<form name="form1" id="form1" method="post" action="" autocomplete="off">
					<input name="id" ng-model="x.id" hidden>

					<div class="form-group">
						<label for="track-ship">Shipment</label>
						<select id="track-ship" name="sh_id" class="form-control" ng-model="x.sh_id"
								ng-change="fetch_data_by_id(x.sh_id)" required>
							<option value="">— Select a shipment —</option>
							<option ng-repeat="s in ship_main" value="{{s.id}}">{{s.c_name}} #{{s.id}}</option>
						</select>
					</div>

					<div class="form-group">
						<label for="track-type">Status</label>
						<select id="track-type" name="type" class="form-control" ng-model="x.type" required>
							<option value="">— Select a status —</option>
							<option value="1">Processing</option>
							<option value="2">Picked up</option>
							<option value="3">In transit</option>
							<option value="4">Delivered</option>
						</select>
					</div>

					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="DOB1">Date</label>
								<input id="DOB1" name="date" class="form-control" ng-model="x.date" required>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="track-time">Time</label>
								<input id="track-time" name="time" class="form-control" ng-model="x.time">
							</div>
						</div>
					</div>

					<div class="form-group">
						<label for="track-place">Place</label>
						<input id="track-place" name="place" class="form-control" ng-model="x.place"
							   placeholder="Where the shipment is now">
					</div>

					<div class="form-group">
						<label for="track-remarks">Remarks</label>
						<textarea id="track-remarks" name="remarks" class="form-control"
								  ng-model="x.remarks" rows="3"
								  placeholder="Anything the customer should know"></textarea>
					</div>

					<div class="sa-form-actions">
						<button type="submit" id="submitbtn" accesskey="s" ng-click="save_data(x)"
								class="btn btn-info" ng-disabled="form1.$invalid">
							<i class="fa fa-check"></i> Save update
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
