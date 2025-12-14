<?php include 'db.php';
$id = $_GET['id'];
$q = mysqli_query($connect, "SELECT * FROM films WHERE id=$id");
$data = mysqli_fetch_array($q);
$current = explode(", ", $data['genres']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Film</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-lg mx-auto mt-10 p-6 bg-white shadow rounded">
    <h1 class="text-2xl font-bold mb-4">Edit Film</h1>

    <form method="POST">
        <label>Nama Film</label>
        <input type="text" name="name" value="<?= $data['name'] ?>" class="w-full p-2 border rounded mb-4">

        <label>Genre Film</label>
        <select name="genres[]" multiple size="5" class="w-full p-2 border rounded mb-4">
            <?php
            $list = ["Action","Comedy","Drama","Horror","Fantasy"];
            foreach($list as $g){
                $selected = in_array($g, $current) ? "selected" : "";
                echo "<option $selected>$g</option>";
            }
            ?>
        </select>

        <button name="submit" class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
    </form>
</div>

</body>
</html>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $genres = implode(", ", $_POST['genres']);

    mysqli_query($connect, "UPDATE films SET name='$name', genres='$genres' WHERE id=$id");
    header("Location: index.php");
}
?>
