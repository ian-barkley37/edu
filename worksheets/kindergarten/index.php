<!DOCTYPE html>
<html>
<head>
	<title>EduGPT Downloadables</title>
	<style>
		body {
			background-color: #F8FCFF;
			font-family: Arial, sans-serif;
		}
		h1 {color: #35353c;
			margin-left: 30px;
			
		}
		ul {
			list-style-type: none;
			padding: 0;
			margin-left:55px;
		}
		li {
			margin: 35px 5px;
		}
		a {
			color: #7c7c8d;
			text-decoration: none;
			font-weight:600;
			padding-bottom:5px;
		}
		a:hover {
			text-decoration: underline;
		}
	</style>
</head>
<body>
	<h1>Worksheets</h1>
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