<?php
$conn = new mysqli("localhost","root","","vaultpay");
if($conn->connect_error) die("DB Error");
session_start();
?>