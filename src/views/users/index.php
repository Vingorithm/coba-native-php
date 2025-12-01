<?php include __DIR__ . '/../layout/header.php'; ?>
<!-- Ini atas juga buat panggil navbar/header -->

<h1>Daftar User</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
    </tr>

    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['name'] ?></td>
            <td><?= $u['email'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<!-- Ini buat panggil footernya, kalo pake native gini -->
<?php include __DIR__ . '/../layout/footer.php'; ?>
