<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $festival_name= trim($_POST["festival_name"]);
  $days= trim($_POST["days"]);

if ($festival_name  == "" || !is_numeric($days)) {
	echo "please enter name and a  days.";

	}else{
   $stmt = $conn->prepare ("INSERT INTO exam_festivals (festival_name , days) VALUES (?, ?)"); 
  // Prepare the SQL query template
 $stmt->execute([$festival_name , $days]);
  header("Location: index.php");
    exit;
}
}
  
?>
<!DOCTYPE html>
<html>
<head>
<title> ADD </title>
</head>
<body>

<h1>add something </h1>
<form method="post">
   <label for="festival_name">festival name </label>
   <input type="text" id="snackName" name="snackName" required>      

   <label for="days">days</label>
   <input type="number" id="days" name="days" required>
   <button type="submit ">save </button>
</form>
</body>
</html>