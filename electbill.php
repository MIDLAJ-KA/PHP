<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Calculation</title>
</head>
<body>

<h2>Electricity Bill Rate</h2>

<table border="1">
    <tr>
        <th>UNITS CONSUMED</th>
        <th>AMOUNT</th>
    </tr>

    <tr>
        <td>Up to  100</td>
        <td>1.50</td>
    </tr>

    <tr>
        <td>101-200</td>
        <td>2.50</td>
    </tr>

    <tr>
        <td>201-300</td>
        <td>4</td>
    </tr>

    <tr>
        <td>Above 300</td>
        <td>5</td>
    </tr>
</table>

<br>

<h2>Enter Consumer Details</h2>

<form method="post" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Units:
    <input type="number" name="units" min="0" required>
    <br><br>

    <button type="submit">Submit</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'] ?? "";
    $units = (int)($_POST['units'] ?? 0);

    echo "<h3>Electricity Bill Details</h3>";
    if(!preg_match("/^[a-zA-Z]+$/",$name)){
     echo "Enter a valid name<br>";
    }
    else{
    echo "Name =".htmlspecialchars($name). "<br>";
    }

    

    echo "<br>Units Consumed: " . $units;

    if ($units <=100) {
        $bill = $units * 1.50;
    }

    elseif ($units <=200) {
        $bill = $units * 2.50;
    }


    elseif ($units <= 300) {
        $bill = $units * 4;
    }
    else{
        $bill= $units * 5;
    }


    echo "<br>Electricity Bill: Rs. " . $bill;

}

?>

</body>
</html>
 