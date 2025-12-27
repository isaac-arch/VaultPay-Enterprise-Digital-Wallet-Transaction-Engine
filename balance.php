<?php include("../config/db.php");
$uid=$_SESSION['user']['id'];
$w=$conn->query("SELECT balance FROM wallets WHERE user_id=$uid")->fetch_assoc();
echo json_encode($w);