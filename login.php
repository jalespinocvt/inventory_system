<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password, $user['password'])){

            $_SESSION['username'] = $username;

            header("Location: dashboard.php");

        } else {

            $message = "Incorrect Password!";
        }

    } else {

        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>LOGIN SYSTEM</h2>

<?php if($message != ""){ ?>
<div class="error">
    <?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit" name="login">
Login
</button>

</form>

<br>

<a href="register.php">Create Account</a>

</div>

</body>
</html>