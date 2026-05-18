<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>INVENTORY SYSTEM</h1>

<div class="nav">

<a href="dashboard.php">Dashboard</a>

<a href="categories.php">Categories</a>

<a href="products.php">Products</a>

<a href="activity_logs.php">Activity Logs</a>

<a href="logout.php">Logout</a>

</div>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>

<p>
This system demonstrates:
</p>

<ul>
<li>User Management</li>
<li>One-to-Many Relationship</li>
<li>Search Functionality</li>
<li>Activity Logs</li>
</ul>

</div>

</body>
</html>