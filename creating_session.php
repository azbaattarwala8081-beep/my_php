<?php
	session_start()
?>
<html>
	<body>
		<?php
			$_SESSION["roll_no"]="23BCA27";
			$_SESSION["name"]="KATHI SAFURA";
			$_SESSION["year"]="TYBCA";
			$_SESSION["dob"]="06-08-2002";
			$_SESSION["city"]="Bharuch";
			
			echo "<h3 style='color:skyblue'>Session variables created SUCCESSFULLY!</h3>"
		?>
	</body>
</html>