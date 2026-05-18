<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

if(isset($_POST['add'])){

    $category_id = $_POST['category_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];

    mysqli_query($conn,
    "INSERT INTO products(category_id,product_name,price)
    VALUES('$category_id','$product_name','$price')");

    mysqli_query($conn,
    "INSERT INTO activity_logs(username, action)
    VALUES(
    '".$_SESSION['username']."',
    'Inserted Product: $product_name'
    )");
}

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$query = mysqli_query($conn,
"SELECT products.*, categories.category_name
FROM products
INNER JOIN categories
ON products.category_id = categories.id
WHERE product_name LIKE '%$search%'
OR category_name LIKE '%$search%'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="nav">

<a href="dashboard.php">Dashboard</a>
<a href="categories.php">Categories</a>
<a href="activity_logs.php">Activity Logs</a>
<a href="logout.php">Logout</a>

</div>

<h2>PRODUCT MANAGEMENT</h2>

<form method="POST">

<select name="category_id">

<?php

$categories = mysqli_query($conn,
"SELECT * FROM categories");

while($cat=mysqli_fetch_assoc($categories)){

?>

<option value="<?php echo $cat['id']; ?>">

<?php echo $cat['category_name']; ?>

</option>

<?php } ?>

</select>

<input type="text"
name="product_name"
placeholder="Product Name"
required>

<input type="number"
step="0.01"
name="price"
placeholder="Price"
required>

<button type="submit"
name="add">
Add Product
</button>

</form>

<hr>

<form method="GET">

<input type="text"
name="search"
placeholder="Search">

<button type="submit">
Search
</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Category</th>
<th>Product</th>
<th>Price</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['price']; ?></td>

<td>

<a href="edit_product.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="delete_product.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>