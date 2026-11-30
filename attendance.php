<html>
<head>
<title>attendance</title>
</head>
<body>
<table border=2>
<tr>
<th>Attendance Percentage</th>
<th>Score</th>
</tr>
<tr>
<td>91-100</td>
<td>8</td>
</tr>

<tr>
<td>87-90</td>
<td>7</td>
</tr>

<tr>
<td>83-86</td>
<td>5</td>
</tr>

<tr>
<td>79-82</td>
<td>3</td>
</tr>

<tr>
<td>75-78</td>
<td>1</td>
</tr>
</table>


<form method="post" action="">
  Name: <input name="name">
percentage: <input name="percentage">
  <button type="submit">Send</button>
</form>
<?php
if($_SERVER['REQUEST_METHOD'] =='POST'){
$name=$_POST['name']??"";
$attper=(int)($_POST['percentage']??0);
echo "Name:". $name;
if($attper>=91){
echo "<br>".$attper." =ATTENDANCE MARK 8 MARKS";
}
elseif($attper>=86 && $attper<91){
echo "<br>" . $attper . "=ATENDANCE MARK 7 MARKS";
}
elseif($attper>=83 && $attper<86){
echo "<br>" . $attper . "=ATENDANCE MARK 5 MARKS";
}
elseif($attper>=79 && $attper<82){
echo "<br>" . $attper . "=ATENDANCE MARK 3 MARKS";
}
elseif($attper>=75 && $attper<78){
echo "<br>" . $attper . "=ATENDANCE MARK 1 MARKS";
}else{
echo "<br>" .$attper . "=ATTENDANCE MARK";
}
}
?>
</body>
</html>


