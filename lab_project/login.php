<?php
session_start();
include 'config/database.php';

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $res=$conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
    if($res->num_rows>0){
        $_SESSION['user']=$username;
        header("Location: dashboard.php");
    }else{
        $error="Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="main-container">
<h1>Login</h1>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit">Login</button>
</form>
</div>

</body>
</html>