<?php

$servername = "localhost";
$username = "u603611739_panel";
$password = "V9?l#nYlI";
$dbname = "u603611739_panel";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  
?>