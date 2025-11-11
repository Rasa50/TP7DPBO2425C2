<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $assetModel->create($_POST['asset_name'], $_POST['asset_type'], $_POST['current_price']);
        header("Location: index.php?page=assets"); exit;
    } elseif ($_POST['action'] === 'update') {
        $assetModel->update($_POST['asset_id'], $_POST['asset_name'], $_POST['asset_type'], $_POST['current_price']);
        header("Location: index.php?page=assets"); exit;
    }
}
if (isset($_GET['delete_id'])) {
    $assetModel->delete((int)$_GET['delete_id']);
    header("Location: index.php?page=assets"); exit;
}

$assets = $assetModel->readAll();
?>
<h2>Daftar Asset</h2>
<p><a href="index.php?page=assets&action=add">+ Tambah Asset</a></p>

<?php if (isset($_GET['action']) && $_GET['action'] === 'add'): ?>
    <?php include 'asset_form.php'; ?>
<?php elseif (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])): ?>
    <?php 
        $data = $assetModel->read((int)$_GET['id']);
        include 'asset_form.php';
    ?>
<?php else: ?>
<table>
    <tr><th>ID</th><th>Nama</th><th>Tipe</th><th>Harga</th><th>Aksi</th></tr>
    <?php foreach($assets as $a): ?>
    <tr>
        <td><?= htmlspecialchars($a['asset_id']) ?></td>
        <td><?= htmlspecialchars($a['asset_name']) ?></td>
        <td><?= htmlspecialchars($a['asset_type']) ?></td>
        <td><?= number_format($a['current_price'],2,',','.') ?></td>
        <td>
            <a href="index.php?page=assets&action=edit&id=<?= $a['asset_id'] ?>">Edit</a> |
            <a href="index.php?page=assets&delete_id=<?= $a['asset_id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
