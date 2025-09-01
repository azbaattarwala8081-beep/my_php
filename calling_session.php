<?php
	session_start()
?>
<html>
	<head>
		<style>
			body{
				font-size:22px;
				color:brown;
			}
			b{
				color:blue;
			}
		</style>
	</head>
	<body>
		<?php
			echo "<b>Roll No : </b>".$_SESSION["roll_no"]."</br>";
			echo "<b>Name : </b>".$_SESSION["name"]."</br>";
			echo "<b>Year : </b>".$_SESSION["year"]."</br>";
			echo "<b>DOB : </b>".$_SESSION["dob"]."</br>";
		?>
	</body>
</html>