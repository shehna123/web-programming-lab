
<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
</head>
<body>

<h1>Attendance Mark</h1>

<table border="2">
    <tr>
        <th>ATTENDANCE PERCENTAGE</th>
        <th>MARKS</th>
    </tr>
    <tr><td>91 - 100</td><td>8</td></tr>
    <tr><td>86 - 90</td><td>7</td></tr>
    <tr><td>83 - 85</td><td>5</td></tr>
    <tr><td>79 - 82</td><td>3</td></tr>
    <tr><td>75 - 78</td><td>1</td></tr>
</table>

<br>

<form method="post" action="">
    Name:
    <input type="text" name="name" required>
    <br><br>

    Percentage:
    <input type="number" name="percentage"
           min="0" max="100" required>
    <br><br>

    <button type="submit" name="submit">Convert</button>
</form>

<?php

if (isset($_POST['submit'])) {

    $name =$_POST['name'];
    $percentage = (int)$_POST['percentage'];

    if ($percentage < 0 || $percentage > 100) {
        echo "<h3>Invalid Attendance Percentage</h3>";
    }
    else {

        if ($percentage >= 91 && $percentage <= 100) {
            $marks = 8;
        }
        elseif ($percentage >= 86 && $percentage <= 90) {
            $marks = 7;
        }
        elseif ($percentage >= 83 && $percentage <= 85) {
            $marks = 5;
        }
        elseif ($percentage >= 79 && $percentage <= 82) {
            $marks = 3;
        }
        elseif ($percentage >= 75 && $percentage <= 78) {
            $marks = 1;
        }
        else {
            $marks = 0;
        }

        echo "<h2>Attendance Result</h2>";
        echo "Name: " . $name . "<br>";
        echo "Attendance Percentage: " . $percentage . "%<br>";
        echo "Attendance Marks: " . $marks;
    }
}

?>

</body>
</html>
