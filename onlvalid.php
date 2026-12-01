


<!DOCTYPE html>
<html>
<head>
    <title>Validation</title>
</head>
<body>

<form method="POST" action="">

    Name:
    <input type="text" name="name">
    <br><br>

    Ph No:
    <input type="text" name="phno">
    <br><br>

    Email:
    <input type="email" name="email">
    <br><br>

    <button type="submit">Submit</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'] ?? "";
    $mobile = $_POST['phno'] ?? "";
    $email = $_POST['email'] ?? "";

   
    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        echo "Enter a valid name<br>";
    } else {
        echo "Name = " . htmlspecialchars($name) . "<br>";
    }

    
    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        echo "Enter valid number<br>";
    } else {
        echo "Phone Number = " . htmlspecialchars($mobile) . "<br>";
    }

    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Enter valid email";
    } else {
        echo "Email = " . htmlspecialchars($email);
    }
}

?>

</body>
</html>
