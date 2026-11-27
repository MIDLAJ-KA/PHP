<html>
<head><title>student</title></head>
<body>
<h2><u><center>STUDENT NAMES</h2></u></center>
<?php
$name=["panca","siju","chiers","kings","anamu"];
$t=$name;
echo "<h3>DISPLAYING using print_r()</h3>";
echo "<br><br>";
print_r($name);
echo "<h3>sorting using asort()</h3>";
echo "<br><br>";
asort($name);
print_r($name);

echo "<h3>sorting using arsort()</h3>";
echo "<br><br>";
arsort($name);
print_r($name);
?>
</body>
</html>