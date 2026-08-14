<div class="sa-page-head">
	<div>
		<ol class="breadcrumb">
			<li><a href="#/home">Dashboard</a></li>
			<li class="active">Activity logs</li>
		</ol>
		<h1 class="sa-page-title">Activity logs</h1>
		<p class="sa-page-sub">A record of changes made through this panel.</p>
	</div>
</div>

<div class="sa-card">
	<div class="sa-card-head">
		<div class="input-group custom_addon sa-mb-0">
			<div class="input-group-addon"><i class="fa fa-search"></i></div>
			<input type="text" ng-model="search_text" placeholder="Search logs…">
		</div>
	</div>

	<div class="table-data" ng-if="datadb.length">
		<table class="table table-hover">
			<thead>
				<tr class="active">
					<th>Action</th>
					<th class="sa-cell-nowrap">User</th>
					<th class="sa-cell-nowrap">Date</th>
					<th class="sa-cell-nowrap">Time</th>
					<th class="sa-cell-nowrap">Recorded</th>
					<th class="sa-cell-nowrap" style="width:110px">Detail</th>
				</tr>
			</thead>
			<tbody>
				<tr dir-paginate="x in datadb | filter: search_text | itemsPerPage: 15" pagination-id="logs">
					<td>{{x.data_title}}</td>
					<td class="sa-cell-nowrap">{{x.user || '—'}}</td>
					<td class="sa-cell-nowrap sa-muted">{{x.date}}</td>
					<td class="sa-cell-nowrap sa-muted">{{x.time}}</td>
					<td class="sa-cell-nowrap sa-muted">{{x.timestamp}}</td>
					<td class="sa-cell-nowrap">
						<button class="btn btn-default btn-xs" ng-click="fetch_log(x.auto_id)">
							<i class="fa fa-eye"></i> View
						</button>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="sa-empty" ng-if="!datadb.length">
		<i class="fa fa-history"></i>
		<h4>No activity recorded</h4>
		<p>Changes made through the admin panel will be logged here.</p>
	</div>

	<div class="sa-card-foot" ng-if="datadb.length">
		<dir-pagination-controls boundary-links="true" pagination-id="logs"
								 on-page-change="pageChangeHandler(newPageNumber)"
								 template-url="app/pagination"></dir-pagination-controls>
	</div>
</div>

<!-- Detail modal. #modalbtn is opened programmatically by ctrl_logs.js. -->
<button type="button" id="modalbtn" data-toggle="modal" data-target="#myModal" style="display:none"></button>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title" id="myModalLabel"></h4>
			</div>
			<div class="modal-body"></div>
		</div>
	</div>
</div>
