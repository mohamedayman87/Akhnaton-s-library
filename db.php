<?php
$host="localhost";
$user= "root";
$pass="";
$data="akhnaton";
$con= mysqli_connect($host,$user,$pass,$data);

if(!$con)die(mysqli_connect_error());