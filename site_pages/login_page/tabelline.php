<!DOCTYPE html>

<!-- http://localhost/~Hermann/index.php -->

<html>
<head>
</head>
<body>
<h1>Tabella tabelline</h1>

<?php
  echo "<table border=\"1\">";
  echo "<tr>";
	for($i = 0; $i<5; $i++){
	  echo "<th>Colonna ", chr($i + 65), "</th>";
	}
  echo "</tr>";

	for($i=0;$i<5;$i++){echo "<tr>"; for($j=0;$j<5;$j++){echo "<td>", $i, "*", $j, "=", $i*$j, "</td>";} echo "</tr>";}

  echo "</table>";
?>
</body>
</html>