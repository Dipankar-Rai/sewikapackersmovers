<?php
/**
 * Album manager. Rendered inside the gallery modal, so it opens with no page
 * header of its own.
 */
?>
<div class="row" ng-controller="ctrl_album">

	<div class="col-md-5">
		<form name="form2" id="form2" ng-submit="save_data(x)">
			<input type="text" name="id" ng-model="x.album_id" hidden>
			<div id="validation2"></div>

			<div class="form-group">
				<label for="album-title">Album title</label>
				<input id="album-title" ng-model="x.title" name="title" class="form-control"
					   autofocus placeholder="e.g. Office relocations" required>
			</div>

			<div class="form-group">
				<label>Description</label>
				<summernote config="options" ng-model="x.description"></summernote>
				<textarea name="description" ng-model="x.description" hidden></textarea>
			</div>

			<div id="result2"></div>
			<div id="webprogress2" style="display: none">
				<img src="<?= base_url('assets/images/progress/ajax-loader9.gif') ?>" alt="Saving">
			</div>

			<div class="sa-form-actions">
				<button type="submit" id="submitbtn2" accesskey="s" class="btn btn-info"
						ng-disabled="form2.$invalid">
					<i class="fa fa-check"></i> Save album
				</button>
				<a class="btn btn-default" accesskey="c" ng-click="filter_new()">Cancel</a>
			</div>
		</form>
	</div>

	<div class="col-md-7">
		<?php include 'data.php'; ?>
	</div>
</div>
