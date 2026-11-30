<?php
$name=$_GET['name']?:'Guest';
$age=(int)($_GET['age']??0);
echo"Hello".$name;
echo'<a href="http://localhost/phpmid25/sup1.html"><br>ENTER ANOTHER NAME</a>';
?>