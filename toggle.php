<?php
include 'db.php';
$id = $_GET['id'];

mysqli_query($connect, "UPDATE films SET watched = 1 - watched WHERE id=$id");

header("Location: index.php");
?>
