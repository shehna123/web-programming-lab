<!DOCTYPE html>
<html>
<head>
<title>student names</title>
</head>
<body>
<h2>STUDENT NAMES ARRAY</h2>
<?php
$name=["shehna","shradha","shafi","niranjana","anamika"];
$t=$name;
echo "<h3>displaying usint print_r</h3>";
print_r($name);
echo "<br><br>";
echo "<h3>sorting using asort </h3>";
asort($name);
print_r($name);
echo "<br><br>";
echo "<h3>sorting using arsort </h3>";
asort($name);
print_r($name);

?>
</body
</html>