<html><head><title>income tax</title></head>
<h2><u>INCOME TAX</h2></u>
<body>
<table border="2">
<tr>
<th>INCOME RATIO</th>
<th>TAX</th>
</tr>
<tr>
<td> Upto 2,50,000 </td>
<td> No Tax </td>
</tr>

<tr>
<td> 2,50,000 - 5,00,000 </td>
<td> 5% Tax </td>
</tr>

<tr>
<td> 5,00,001 - 10,00,000 </td>
<td> 20% Tax </td>
</tr>

<tr>
<td> Above 10,00,000 </td>
<td> 30% Tax</td>
</tr>
</table><br><br>
<form method="post" action="">
NAME:<input type="text" name="name"><br><br>
Income:<input type="number" name="inc"<br><br>
<br>
<button type="submit">Submit</button>
</form>
<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$name=$_POST['name']??"";
	$income=(int)($_POST['inc']??0);
	echo "<h3>INCOME TAX RECIEPT</h3>";
	if(!preg_match("/^[a-zA-Z]+$/",$name)){
	echo "Enter valid Name";	
	}
	 else{
	  echo "Name =".htmlspecialchars($name). "<br>";
 	   }
	if($income <= 250000)
 	{
	$tax=0;
	}
	elseif($income<=500000){
	$tax=$income * 5/100;
	}
	elseif($income<=1000000){
	$tax=$income * 20/100;
	}
	else{
	$tax=$income * 30/100;
	}
	echo "Income=" . $income . "<br>";
	echo "TAX of The Income=" . $tax;

	
}
?>
</body>
</html>