<html>
<head>
<title>student details</title>
</head>
<body>
<h2>List of MCA Student</h2>
<?php
$students=array("ABINAV","AJAY","ADARSH","AMAL");
echo "<table border='1'>";

echo "<tr>";
echo "<th>Si.No</th>";
echo "<th>Student Name</th>";
echo "</tr>";
for($i=0;$i<count($students);$i++)
{
echo "<tr>";
echo "<td>" . ($i+1) . "</td>";
echo "<td>" . $students[$i]. "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>