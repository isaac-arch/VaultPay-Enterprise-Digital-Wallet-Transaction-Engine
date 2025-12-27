<?php include("config/db.php");
if(isset($_POST['send'])){
 $to=$_POST['email'];
 $amt=$_POST['amount'];
 $sender=$_SESSION['user']['id'];

 $sWallet=$conn->query("SELECT * FROM wallets WHERE user_id=$sender")->fetch_assoc();
 $rUser=$conn->query("SELECT * FROM users WHERE email='$to'")->fetch_assoc();
 $rWallet=$conn->query("SELECT * FROM wallets WHERE user_id=".$rUser['id'])->fetch_assoc();

 if($sWallet['balance'] >= $amt){
  $ref=uniqid("TRX");

  // debit sender
  $conn->query("UPDATE wallets SET balance=balance-$amt WHERE id=".$sWallet['id']);
  $conn->query("INSERT INTO transactions VALUES(NULL,'$ref',{$sWallet['id']},'debit',$amt,'Transfer to $to',NOW())");

  // credit receiver
  $conn->query("UPDATE wallets SET balance=balance+$amt WHERE id=".$rWallet['id']);
  $conn->query("INSERT INTO transactions VALUES(NULL,'$ref',{$rWallet['id']},'credit',$amt,'Transfer from sender',NOW())");
 }
}
?>
<form method="post">
<input name="email" placeholder="Receiver Email"><br>
<input name="amount" type="number"><br>
<button name="send">Send</button>
</form>