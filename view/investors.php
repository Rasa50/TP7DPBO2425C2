<?php
// Handle create/update/delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    if ($act === 'create') {
        $investorModel->create($_POST['name'], $_POST['email'], $_POST['join_date']);
        header("Location: index.php?page=investors"); exit;
    } elseif ($act === 'update') {
        $investorModel->update($_POST['investor_id'], $_POST['name'], $_POST['email'], $_POST['join_date']);
        header("Location: index.php?page=investors"); exit;
    }
}
if (isset($_GET['delete_id'])) {
    $investorModel->delete((int)$_GET['delete_id']);
    header("Location: index.php?page=investors"); exit;
}

$investors = $investorModel->readAll();
?>
<h2>Daftar Investor</h2>
<p><a href="index.php?page=investors&action=add">+ Tambah Investor</a></p>

<?php if (isset($_GET['action']) && $_GET['action'] === 'add'): ?>
    <?php include 'investor_form.php'; ?>
<?php elseif (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])): ?>
    <?php 
        $data = $investorModel->read((int)$_GET['id']);
        include 'investor_form.php';
    ?>
<?php else: ?>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Join Date</th><th>Aksi</th></tr>
    <?php foreach($investors as $inv): ?>
    <tr>
        <td><?= htmlspecialchars($inv['investor_id']) ?></td>
        <td><?= htmlspecialchars($inv['name']) ?></td>
        <td><?= htmlspecialchars($inv['email']) ?></td>
        <td><?= htmlspecialchars($inv['join_date']) ?></td>
        <td>
            <a href="index.php?page=investors&action=edit&id=<?= $inv['investor_id'] ?>">Edit</a> |
            <a href="index.php?page=investors&delete_id=<?= $inv['investor_id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
