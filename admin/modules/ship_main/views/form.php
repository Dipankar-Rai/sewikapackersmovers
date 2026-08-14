<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Shipment orders</li>
		</ol>
		<h1 class="sa-page-title">Shipment orders</h1>
		<p class="sa-page-sub">Consignments booked for transport. Each one can carry tracking updates.</p>
	</div>
</div>

<div class="row">

	<div class="col-md-5">
		<div class="sa-card">
			<div class="sa-card-head">
				<div>
					<h3 class="sa-card-title">{{x.id ? 'Edit order' : 'New order'}}</h3>
					<p class="sa-card-sub">A tracking ID is generated when the order is saved.</p>
				</div>
			</div>

			<div class="sa-card-body">
				<form name="form1" id="form1" method="post" action="" autocomplete="off">
					<input name="id" ng-model="x.id" hidden>

					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="ship-lr">L.R. no.</label>
								<input id="ship-lr" name="lr_no" class="form-control" ng-model="x.lr_no" required>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="ship-name">Customer name</label>
								<input id="ship-name" name="c_name" class="form-control" ng-model="x.c_name" required>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="ship-from">Moving from</label>
								<input id="ship-from" name="ship_from" class="form-control" ng-model="x.ship_from" required>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="ship-to">Moving to</label>
								<input id="ship-to" name="ship_to" class="form-control" ng-model="x.ship_to" required>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label for="ship-type">Type of goods</label>
						<select id="ship-type" name="ship_type" class="form-control" ng-model="x.ship_type" required>
							<option value="" disabled selected>— Select type of goods —</option>
							<option value="household goods">Household goods</option>
							<option value="office goods">Office goods</option>
							<option value="industrial goods">Industrial goods</option>
							<option value="two wheeler">Two wheeler</option>
							<option value="car">Car</option>
						</select>
					</div>

					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="DOB1">Booking date</label>
								<input id="DOB1" name="date" class="form-control" ng-model="x.date">
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="DOB2">Expected delivery</label>
								<input id="DOB2" name="ex_del_date" class="form-control" ng-model="x.ex_del_date">
							</div>
						</div>
					</div>

					<div class="sa-form-actions">
						<button type="submit" id="submitbtn" accesskey="s" ng-click="save_data(x)"
								class="btn btn-info" ng-disabled="form1.$invalid">
							<i class="fa fa-check"></i> Save order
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
