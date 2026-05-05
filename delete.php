<?php

include "db.php";
$id=$_GET['id'];
$query="DELETE FROM orders where id = $id";
mysqli_query($con,$query);
header("location: search.php");


?>