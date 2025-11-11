<?php
$editing = isset($data) && !empty($data);
$action = $editing ? 'update' : 'create';
?>
<h3><?= $editing ? 'Edit Asset' : 'Tambah Asset' ?></h3>
<form method="post" action="index.php?page=assets">
    <?php if ($editing): ?>
        <input type="hidden" name="asset_id" value="<?= htmlspecialchars($data['asset_id']) ?>">
    <?php endif; ?>
    <input type="hidden" name="action" value="<?= $action ?>">

    <label>Nama Asset</label><br>
    <input type="text" name="asset_name" required value="<?= $editing ? htmlspecialchars($data['asset_name']) : '' ?>"><br>

    <label>Tipe</label><br>
    <input type="text" name="asset_type" value="<?= $editing ? htmlspecialchars($data['asset_type']) : '' ?>"><br>

    <label>Harga Saat Ini</label><br>
    <input type="number" step="0.01" name="current_price" required value="<?= $editing ? htmlspecialchars($data['current_price']) : '' ?>"><br><br>

    <button type="submit"><?= $editing ? 'Update' : 'Simpan' ?></button>
    <a href="index.php?page=assets">Batal</a>
</form>
