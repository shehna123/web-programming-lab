<html>
<head><title>se students</title></head>
<body>
<h2>Cricket players</h2>
<?php
$students=array("shreyas iyer","shubman gill","rohit sharma","virat kohli");
echo "<table border='2'>";
echo "<tr>";
echo "<th>SL NO</th>";
echo "<th>player name</th>";
echo "</tr>";
for($i=0;$i<count($students);$i++){
echo "<tr><td>".($i+1)."</td>"."<td>".$students[$i]."</td></tr>";
}
echo "</table>";
?>
</body>
</html>