<?php include("config/db.php");
$uid=$_SESSION['user']['id'];
$wallet=$conn->query("SELECT * FROM wallets WHERE user_id=$uid")->fetch_assoc();
$res=$conn->query("SELECT * FROM transactions WHERE wallet_id=".$wallet['id']);
while($t=$res->fetch_assoc()){
 echo "{$t['type']} ₦{$t['amount']} - {$t['description']}<br>";
}