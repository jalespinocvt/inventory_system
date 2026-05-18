<?php
session_start();
include 'db.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM categories WHERE id='$id'");

$row = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $category = $_POST['category'];

    mysqli_query($conn,
    "UPDATE categories
    SET category_name='$category'
    WHERE id='$id'");

    mysqli_query($conn,
    "INSERT INTO activity_logs(username, action)
    VALUES(
    '".$_SESSION['username']."',
    'Updated Category ID $id'
    )");

    header("Location: categories.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Category</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>EDIT CATEGORY</h2>

<form method="POST">

<input type="text"
name="category"
value="<?php echo $row['category_name']; ?>">

<button type="submit"
name="update">
Update
</button>

</form>

</div>

</body>
</html>