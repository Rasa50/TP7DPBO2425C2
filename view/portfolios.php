<?php
// handle buy (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buy') {
    $portfolioModel->buyAsset((int)$_POST['investor_id'], (int)$_POST['asset_id'], (int)$_POST['quantity'], (float)$_POST['purchase_price'], $_POST['purchase_date']);
    header("Location: index.php?page=portfolios"); exit;
}
// handle delete transaction
if (isset($_GET['delete_tx'])) {
    $portfolioModel->deleteTransaction((int)$_GET['delete_tx']);
    header("Location: index.php?page=portfolios"); exit;
}

$transactions = $portfolioModel->readAll();
$investors = $investorModel->readAll();
$assets = $assetModel->readAll();
?>
<h2>Transaksi Portofolio</h2>
<p><a href="index.php?page=portfolios&action=buy">+ Beli Aset</a></p>

<?php if (isset($_GET['action']) && $_GET['action'] === 'buy'): ?>
    <?php include 'buy_form.php'; ?>
<?php else: ?>
<table>
    <tr><th>ID</th><th>Investor</th><th>Asset</th><th>Qty</th><th>Harga Beli</th><th>Tanggal</th><th>Aksi</th></tr>
    <?php foreach($transactions as $t): ?>
    <tr>
        <td><?= htmlspecialchars($t['transaction_id']) ?></td>
        <td><?= htmlspecialchars($t['investor_name']) ?></td>
        <td><?= htmlspecialchars($t['asset_name']) ?></td>
        <td><?= htmlspecialchars($t['quantity']) ?></td>
        <td><?= number_format($t['purchase_price'],2,',','.') ?></td>
        <td><?= htmlspecialchars($t['purchase_date']) ?></td>
        <td>
            <a href="index.php?page=portfolios&delete_tx=<?= $t['transaction_id'] ?>" onclick="return confirm('Hapus transaksi?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
