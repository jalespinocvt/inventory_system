<?php
session_start();
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM categories WHERE id='$id'");

mysqli_query($conn,
"INSERT INTO activity_logs(username, action)
VALUES(
'".$_SESSION['username']."',
'Deleted Category ID $id'
)");

header("Location: categories.php");
?>