<?php
include 'db.php';

$message = "";
$class = "";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($check) > 0){

        $message = "Username already exists!";
        $class = "error";

    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn,
        "INSERT INTO users(username,password)
        VALUES('$username','$hashed')");

        $message = "Registration Successful!";
        $class = "message";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>USER REGISTRATION</h2>

<?php if($message != ""){ ?>
<div class="<?php echo $class; ?>">
    <?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit" name="register">
Register
</button>

</form>

<br>

<a href="login.php">Already have an account?</a>

</div>

</body>
</html>