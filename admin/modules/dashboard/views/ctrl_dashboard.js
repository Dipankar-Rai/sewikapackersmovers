//blank line is required
app.controller('ctrl_dashboard',function($scope,$http)
{
	$http.get('login/check_valid_session').success (function(data) {if(data!=1){window.location.assign('<?=site_url("login")?>');}});

	$scope.recent = [];

	// Counters. The controller returns one key per card plus the two
	// "new this week" figures; copying the payload onto the scope keeps this
	// in step when a counter is added server-side.
	$http.get("dashboard/fetch_cards_data").success(function(data)
	{
		angular.forEach(data, function(value, key)
		{
			$scope[key] = value;
		});
	})

	// Latest bookings and contact enquiries, merged and sorted server-side.
	$http.get("dashboard/fetch_recent").success(function(data)
	{
		$scope.recent = angular.isArray(data) ? data : [];
	})

});
