<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] ==='POST'){
	$hotel_name = $_POST["hotel_name"];
	$price= $_POST["price"];
	$city_id=$_POST["city_id"]

	$stmt=$pdo->prepare("INSERT INTO Hotels (hotel_name,price,city_id) VALUES (?,?,?)");
	$stmt->execute( [$hotel_name,$price,$city_id] );
	header("Location:index.php");
	exit();

}

$stmt = $pdo->query("SELECT * FROM Hotels ");
$Hotels = $stmt->fetchAll();
// print_r($books);


?>

<!DOCTYPE html>
<html>
<body>
	<?php foreach($books as $row){
		echo $row["hotel_name"] . "<br>";
		echo $row["price"] . "<br> <br>";
		echo $row["city_id"] . "<br>";


	}
	?>


<form method="POST">
  <label for="hotel_name">hotel_name:</label><br>
  <input type="text" id="hotel_name" name="hotel_name"><br>
  <label for="price">price:</label><br>
  <input type="number" id="price" name="price">
  <label for= "city_id">city_id:</label><br>
  <input type="number" id="city_id" name="city_id"><br>

   <input type="submit">
  

</form>

</body>
</html>