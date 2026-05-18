<?php
session_start();
include 'db.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM products WHERE id='$id'");

$row = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $product_name = $_POST['product_name'];
    $price = $_POST['price'];

    mysqli_query($conn,
    "UPDATE products
    SET product_name='$product_name',
    price='$price'
    WHERE id='$id'");

    mysqli_query($conn,
    "INSERT INTO activity_logs(username, action)
    VALUES(
    '".$_SESSION['username']."',
    'Updated Product ID $id'
    )");

    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>EDIT PRODUCT</h2>

<form method="POST">

<input type="text"
name="product_name"
value="<?php echo $row['product_name']; ?>">

<input type="number"
step="0.01"
name="price"
value="<?php echo $row['price']; ?>">

<button type="submit"
name="update">
Update
</button>

</form>

</div>

</body>
</html>