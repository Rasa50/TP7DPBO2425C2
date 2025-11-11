<h3>Beli Aset (Buat Transaksi)</h3>
<form method="post" action="index.php?page=portfolios">
    <input type="hidden" name="action" value="buy">
    <label>Investor</label><br>
    <select name="investor_id" required>
        <?php foreach($investors as $inv): ?>
            <option value="<?= $inv['investor_id'] ?>"><?= htmlspecialchars($inv['name']) ?> (ID <?= $inv['investor_id'] ?>)</option>
        <?php endforeach; ?>
    </select><br>

    <label>Asset</label><br>
    <select name="asset_id" required>
        <?php foreach($assets as $a): ?>
            <option value="<?= $a['asset_id'] ?>"><?= htmlspecialchars($a['asset_name']) ?> - <?= number_format($a['current_price'],2,',','.') ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity" min="1" required value="1"><br>

    <label>Purchase Price</label><br>
    <input type="number" step="0.01" name="purchase_price" required value="0"><br>

    <label>Purchase Date</label><br>
    <input type="date" name="purchase_date" value="<?= date('Y-m-d') ?>" required><br><br>

    <button type="submit">Beli</button>
    <a href="index.php?page=portfolios">Batal</a>
</form>
