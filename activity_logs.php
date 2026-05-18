<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

$logs = mysqli_query($conn,
"SELECT * FROM activity_logs
ORDER BY log_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Activity Logs</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="nav">

<a href="dashboard.php">Dashboard</a>

<a href="categories.php">Categories</a>

<a href="products.php">Products</a>

<a href="logout.php">Logout</a>

</div>

<h2>ACTIVITY LOGS</h2>

<table>

<tr>
<th>ID</th>
<th>Username</th>
<th>Action</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($logs)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['username']; ?></td>

<td><?php echo $row['action']; ?></td>

<td><?php echo $row['log_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>