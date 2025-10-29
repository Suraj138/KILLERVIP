<?php

$servername = "localhost";
$username = "ywctcxut_killerVip";
$password = "ywctcxut_killerVip00";
$dbname = "ywctcxut_killerVip";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  