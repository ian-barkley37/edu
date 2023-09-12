<!DOCTYPE html>
<html>
<head>
	<title>EduGPT Downloadables</title>
	<style>
		body {
			background-color: #F8FCFF;
			font-family: Arial, sans-serif;
		}
		ul {
			list-style-type: none;
			padding: 0;
		}
		li {
			margin: 5px 0;
		}
		a {
			color: #0000EE;
			text-decoration: none;
		}
		a:hover {
			text-decoration: underline;
		}
	</style>
</head>
<body>
	<h1>Directory Listing</h1>
	<ul>
		<?php
		$dir = "."; // current directory
		if (is_dir($dir)){
			if ($dh = opendir($dir)){
				while (($file = readdir($dh)) !== false){
					if ($file != '.' && $file != '..' && $file != basename($_SERVER['PHP_SELF'])) {
						echo "<li><a href='$file' download>$file</a></li>";
					}
				}
				closedir($dh);
			}
		}
		?>
	</ul>
</body>
</html>