<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Change password</li>
		</ol>
		<h1 class="sa-page-title">Change password</h1>
		<p class="sa-page-sub">Update the password used to sign in to this panel.</p>
	</div>
</div>

<div class="row">
	<div class="col-md-6 col-lg-5">
		<div class="sa-card">
			<div class="sa-card-body">
				<form name="form1" id="form1" ng-submit="save_data()">

					<div class="form-group">
						<label for="currentpass">Current password</label>
						<input class="form-control" ng-model="old" name="currentpass" id="currentpass"
							   type="password" placeholder="Your current password" autofocus required>
					</div>

					<div class="form-group">
						<label for="newpass">New password</label>
						<input type="password" ng-model="new" class="form-control" name="newpass" id="newpass"
							   placeholder="At least 6 characters" required>
						<p class="help-block">Between 6 and 15 characters.</p>
					</div>

					<div class="form-group">
						<label for="cmpassword">Confirm new password</label>
						<input type="password" ng-model="conf" class="form-control" name="cmpassword" id="cmpassword"
							   placeholder="Repeat the new password" required>
						<p class="help-block" ng-if="conf && new !== conf" style="color:#d92d20">
							<i class="fa fa-exclamation-circle"></i> The two passwords do not match.
						</p>
					</div>

					<div id="webprogress" style="display: none">
						<img src="<?= base_url('assets/images/progress/load1.gif') ?>" alt="Saving">
					</div>
					<div id="result"></div>

					<div class="sa-form-actions">
						<button type="submit" id="submitbtn" class="btn btn-info"
								ng-disabled="form1.$invalid" accesskey="s">
							<i class="fa fa-lock"></i> Change password
						</button>
						<a class="btn btn-default" accesskey="c" ng-click="filter_new()">Clear</a>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="col-md-6 col-lg-5">
		<div class="sa-card">
			<div class="sa-card-head">
				<h3 class="sa-card-title">Keeping the panel secure</h3>
			</div>
			<div class="sa-card-body">
				<ul class="sa-tips">
					<li><i class="fa fa-check"></i> Use a password you do not use anywhere else.</li>
					<li><i class="fa fa-check"></i> Longer beats complicated — a short phrase works well.</li>
					<li><i class="fa fa-check"></i> Never share the login; ask for a separate account instead.</li>
					<li><i class="fa fa-check"></i> Change it straight away if you think someone else has it.</li>
				</ul>
			</div>
		</div>
	</div>
</div>
