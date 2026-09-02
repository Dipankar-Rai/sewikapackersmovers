<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shown when CodeIgniter cannot reach MySQL.
 *
 * This file was missing from the html/ error views (only the cli/ copy
 * existed), so a database outage made Exceptions.php fail to include its own
 * error page — the visitor got a stack of PHP include warnings, or on
 * production with display_errors off, a blank white page with no clue what
 * had happened. Wrong credentials are the single most likely thing to go wrong
 * on a fresh deploy, so this is the page that has to work.
 *
 * $heading and $message come from CI_Exceptions::show_error(). $message can
 * carry the raw MySQL error, so it is only rendered when the environment is
 * not production.
 */
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Temporarily unavailable</title>
<style type="text/css">

::selection { background-color: #E13300; color: white; }
::-moz-selection { background-color: #E13300; color: white; }

body {
	background-color: #fff;
	margin: 40px;
	font: 13px/20px normal Helvetica, Arial, sans-serif;
	color: #4F5155;
}

a {
	color: #003399;
	background-color: transparent;
	font-weight: normal;
}

h1 {
	color: #444;
	background-color: transparent;
	border-bottom: 1px solid #D0D0D0;
	font-size: 19px;
	font-weight: normal;
	margin: 0 0 14px 0;
	padding: 14px 15px 10px 15px;
}

code {
	font-family: Consolas, Monaco, Courier New, Courier, monospace;
	font-size: 12px;
	background-color: #f9f9f9;
	border: 1px solid #D0D0D0;
	color: #002166;
	display: block;
	margin: 14px 0 14px 0;
	padding: 12px 10px 12px 10px;
	white-space: pre-wrap;
	word-break: break-word;
}

#container {
	margin: 10px;
	border: 1px solid #D0D0D0;
	box-shadow: 0 0 8px #D0D0D0;
}

p {
	margin: 12px 15px 12px 15px;
}
</style>
</head>
<body>
	<div id="container">
<?php if (defined('ENVIRONMENT') && ENVIRONMENT === 'production'): ?>

		<h1>We are temporarily unavailable</h1>
		<p>
			The site cannot reach its database right now. This is a problem on our
			end, not with your connection, and it is usually short-lived.
		</p>
		<p>
			Please try again in a few minutes. If you need to reach us urgently,
			call us and we will take your booking over the phone.
		</p>

<?php else: ?>

		<h1><?php echo $heading; ?></h1>
		<?php echo $message; ?>
		<p>
			<strong>Check first:</strong> the four <code>SEWIKA_DB_*</code> values in
			<code>deploy-config.php</code>. On cPanel the database and user names are
			both prefixed with the hosting account, and the user must have been added
			to the database with ALL PRIVILEGES.
		</p>
		<p>
			This detail is hidden when <code>ENVIRONMENT</code> is
			<code>production</code>, so a visitor never sees the database name or the
			raw MySQL error.
		</p>

<?php endif; ?>
	</div>
</body>
</html>
