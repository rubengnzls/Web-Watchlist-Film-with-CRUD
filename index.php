<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Watchlist Film</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10 p-6 bg-white rounded-xl shadow">
    <h1 class="text-3xl font-bold mb-6">🎬 Watchlist Film</h1>

    <a href="add.php" class="px-4 py-2 bg-blue-600 text-white rounded">+ Tambah Film</a>

    <div class="mt-6">
        <table class="w-full border">
            <tr class="bg-gray-200">
                <th class="p-2">Nama Film</th>
                <th class="p-2">Genre</th>
                <th class="p-2">Sudah?</th>
                <th class="p-2">Aksi</th>
            </tr>

            <?php
            $data = mysqli_query($connect, "SELECT * FROM films ORDER BY id DESC");
            while($row = mysqli_fetch_array($data)):
            ?>
            <tr class="border">
                <td class="p-2"><?= $row['name'] ?></td>
                <td class="p-2"><?= $row['genres'] ?></td>
                <td class="text-center">
                    <a href="toggle.php?id=<?= $row['id'] ?>" 
                    class="text-sm px-2 py-1 rounded <?= $row['watched'] ? 'bg-green-500 text-white' : 'bg-gray-300' ?>">
                        ✔
                    </a>
                </td>
                <td class="p-2">
                    <a href="edit.php?id=<?= $row['id'] ?>" class="text-blue-600">Edit</a> |
                    <a href="delete.php?id=<?= $row['id'] ?>" class="text-red-600">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>
