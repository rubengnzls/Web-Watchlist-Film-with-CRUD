<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Film</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4">Tambah Film</h1>

    <form method="POST">
        <label>Nama Film</label>
        <input type="text" name="name" class="w-full p-2 border rounded mb-4">

        <label>Genre Film</label>
        <select name="genres[]" class="w-full p-2 border rounded mb-4" multiple size="5">
            <option>Action</option>
            <option>Comedy</option>
            <option>Drama</option>
            <option>Horror</option>
            <option>Fantasy</option>
        </select>
        <button name="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
    </form>

</div>
</body>
</html>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $genres = implode(", ", $_POST['genres']);

    mysqli_query($connect, "INSERT INTO films (name, genres) VALUES ('$name','$genres')");
    header("Location: index.php");
}
?>
