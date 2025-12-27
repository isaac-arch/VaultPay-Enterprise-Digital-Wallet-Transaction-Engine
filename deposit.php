<?php include("config/db.php");
if(isset($_POST['dep'])){
 $amt=$_POST['amount'];
 $uid=$_SESSION['user']['id'];
 $wallet=$conn->query("SELECT * FROM wallets WHERE user_id=$uid")->fetch_assoc();
 $ref=uniqid("DEP");
 $conn->query("UPDATE wallets SET balance=balance+$amt WHERE id=".$wallet['id']);
 $conn->query("INSERT INTO transactions(reference,wallet_id,type,amount,description)
 VALUES('$ref',{$wallet['id']},'credit',$amt,'Deposit')");
}
?>
<form method="post">
<input name="amount" type="number" step="0.01">
<button name="dep">Deposit</button>
</form>