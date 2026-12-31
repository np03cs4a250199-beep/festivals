<?php
require 'connect.php';
$sql = "SELECT * FROM exam_festivals";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
<title>exam</title>

</head>
<body>    

<h1>FESTIVALS</h1>

<p><a href='add.php'>add</a></p>
<table border="1">
    
  <tr>
    <th>festival_name</th>   
    <th>days</th>  

    <th>ID</th>
    <th>city_name</th>
    
  </tr>

    <?php
foreach ($result as $exam_festivals) {
  echo "<tr>";
   echo "<td>" . htmlspecialchars($exam_festivals['festival_name']) . "</td>";
  echo "<td>" . htmlspecialchars($exam_festivals['days']) . "</td>";

   echo "<td>" . htmlspecialchars($exam_festivals['festival_ID']) . "</td>";
 
  
  echo "</tr>";
  }
?>
</table>
</body>
</html>


