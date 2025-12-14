<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($connect, "DELETE FROM films WHERE id=$id");
header("Location: index.php");
?>
