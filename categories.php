<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

if(isset($_POST['add'])){

    $category = $_POST['category'];

    mysqli_query($conn,
    "INSERT INTO categories(category_name)
    VALUES('$category')");

    mysqli_query($conn,
    "INSERT INTO activity_logs(username, action)
    VALUES(
    '".$_SESSION['username']."',
    'Inserted Category: $category'
    )");
}

$categories = mysqli_query($conn,
"SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
<title>Categories</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="nav">

<a href="dashboard.php">Dashboard</a>
<a href="products.php">Products</a>
<a href="activity_logs.php">Activity Logs</a>
<a href="logout.php">Logout</a>

</div>

<h2>CATEGORY MANAGEMENT</h2>

<form method="POST">

<label>Category Name</label>

<input type="text"
name="category"
required>

<button type="submit"
name="add">
Add Category
</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Category</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($categories)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td>

<a href="edit_category.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="delete_category.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>