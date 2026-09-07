//blank line is required
app.controller('ctrl_booking',function($scope,$http){
	$http.get('login/check_valid_session').success (function(data) {if(data!=1){window.location.assign('<?=site_url("login")?>');}});
	
	$scope.loader=function(){
		$http.get("contact/view_booking").success(function(data){
			angular.forEach(data, function(row){
				/* MySQL hands back "2026-09-06 09:05:00". Angular's date filter
				   only parses ISO 8601, where a "T" separates date from time,
				   so it would pass that straight through unformatted. Parsed
				   into a real Date here and kept alongside the raw value, which
				   the search filter still matches on. */
				row.received = new Date(String(row.timestamp).replace(' ', 'T'));
			});
			$scope.datadb=data;
		})
	}
	$scope.loader();
	
	$scope.update_call=function(y){
		$scope.x=y;
	}
	
});