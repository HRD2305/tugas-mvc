<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Author</title>
</head>
<body>
    <h2>Daftar Author</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Negara</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($authors as $author) : ?>
            <tr>
                <td><?= $author['id'] ?></td>
                <td><?= $author['nama'] ?></td>
                <td><?= $author['negara'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>