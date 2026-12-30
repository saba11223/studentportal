<?php
session_start();
include 'db.php';
$msg="";
if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];
$result=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user=mysqli_fetch_assoc($result);
if($user && password_verify($password,$user['password'])){
$_SESSION['user_id']=$user['id'];
$_SESSION['name']=$user['name'];
header("Location: index.php");
exit();
}else{
$msg="Wrong email or password.";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - StudentPortal</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6fb}
nav{background:#4c1d95;padding:15px 30px;display:flex;flex-wrap:wrap;gap:18px;align-items:center}
.logo{color:#fff;font-size:24px;font-weight:bold;margin-right:20px}
nav a{color:#fff;text-decoration:none;font-weight:bold}
.box{background:#fff;width:380px;margin:50px auto;padding:35px;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.08);text-align:center}
.box h1{color:#4c1d95;margin-bottom:20px}
input{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ccc;border-radius:8px}
button{width:100%;padding:12px;background:#4c1d95;color:#fff;border:none;border-radius:8px;font-weight:bold;cursor:pointer}
.msg{color:red;margin-bottom:15px;font-weight:bold}
</style>
</head>
<body>
<nav>
<span class="logo">🎓 StudentPortal</span>
<a href="index.php">Home</a>
<a href="jobs.php">Jobs</a>
<a href="internships.php">Internships</a>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
</nav>
<div class="box">
<h1>Login</h1>
<p class="msg"><?php echo $msg; ?></p>
<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
<br>
<p>New here? <a href="register.php">Create account</a></p>
</div>
</body>
</html>