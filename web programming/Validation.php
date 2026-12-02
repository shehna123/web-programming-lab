<html>
<body>
<h2>Registration Form</h2>

<form method="post">
    Name : <input type="text" name="name"><br><br>
    Email : <input type="text" name="email"><br><br>
    Age : <input type="text" name="age"><br><br>
    Password : <input type="password" name="password"><br><br>
    Confirm Password : <input type="password" name="cpassword"><br><br>
    <input type="submit" name="submit" value="Register">
</form>

<?php
if(isset($_POST['submit']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $age = trim($_POST['age']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // 1. Name Validation
    if($name == "")
    {
        echo "Name can't be blank<br>";
    }
    else if(!preg_match("/^[a-zA-Z ]*$/", $name))
    {
        echo "Name should contain letters only<br>";
    }

    // 2. Email Validation
    else if($email == "")
    {
        echo "Email can't be blank<br>";
    }
    else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "Invalid email format<br>";
    }

    // 3. Age Validation
    else if($age == "")
    {
        echo "Age can't be blank<br>";
    }
    else if(!is_numeric($age))
    {
        echo "Age should be numbers only<br>";
   
