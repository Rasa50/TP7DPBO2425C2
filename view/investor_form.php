<?php
$editing = isset($data) && !empty($data);
$action = $editing ? 'update' : 'create';
?>
<h3><?= $editing ? 'Edit Investor' : 'Tambah Investor' ?></h3>
<form method="post" action="index.php?page=investors">
    <?php if ($editing): ?>
        <input type="hidden" name="investor_id" value="<?= htmlspecialchars($data['investor_id']) ?>">
    <?php endif; ?>
    <input type="hidden" name="action" value="<?= $action ?>">

    <label>Nama</label><br>
    <input type="text" name="name" required value="<?= $editing ? htmlspecialchars($data['name']) : '' ?>"><br>

    <label>Email</label><br>
    <input type="email" name="email" required value="<?= $editing ? htmlspecialchars($data['email']) : '' ?>"><br>

    <label>Join Date</label><br>
    <input type="date" name="join_date" required value="<?= $editing ? htmlspecialchars($data['join_date']) : date('Y-m-d') ?>"><br><br>

    <button type="submit"><?= $editing ? 'Update' : 'Simpan' ?></button>
    <a href="index.php?page=investors">Batal</a>
</form>
