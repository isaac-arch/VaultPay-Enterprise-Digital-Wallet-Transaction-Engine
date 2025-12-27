<?php include("../config/db.php");
$res=$conn->query("SELECT users.name, wallets.balance FROM wallets JOIN users ON users.id=wallets.user_id");
while($r=$res->fetch_assoc()){
 echo $r['name']." - ₦".$r['balance']."<br>";
}