<?php include("../config/db.php");
if(isset($_POST['reg'])){
 $name=$_POST['name'];
 $email=$_POST['email'];
 $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')");
 $uid=$conn->insert_id;
 $conn->query("INSERT INTO wallets(user_id) VALUES($uid)");
 header("Location: login.php");
}
?>
<form method="post">
<input name="name" placeholder="Name"><br>
<input name="email"><br>
<input type="password" name="password"><br>
<button name="reg">Register</button>
</form>