<?php
require_once __DIR__ . '/class/Investor.php';
require_once __DIR__ . '/class/Asset.php';
require_once __DIR__ . '/class/Portfolio.php';

$investorModel = new Investor();
$assetModel = new Asset();
$portfolioModel = new Portfolio();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sistem Pengelolaan Investasi</title>
    <nav class="nav">
        <a href="index.php">Dashboard</a>
        <a href="index.php?page=investors">Investors</a>
        <a href="index.php?page=assets">Assets</a>
        <a href="index.php?page=portfolios">Portfolios</a>
    </nav>
</head>

<body>
    <?php include 'view/header.php'; ?>

    <main class="container">
        <section class="content">
            <?php
            $page = $_GET['page'] ?? null;
            if ($page === 'investors') {
                include 'view/investors.php';
            } elseif ($page === 'assets') {
                include 'view/assets.php';
            } elseif ($page === 'portfolios') {
                include 'view/portfolios.php';
            } else {
                // Dashboard summary
                $invCount = count($investorModel->readAll());
                $assetCount = count($assetModel->readAll());
                $txCount = count($portfolioModel->readAll());
                ?>
                <h2>Dashboard</h2>
                <div class="cards">
                    <div class="card"><h3>Investors</h3><p><?= $invCount ?></p></div>
                    <div class="card"><h3>Assets</h3><p><?= $assetCount ?></p></div>
                    <div class="card"><h3>Transactions</h3><p><?= $txCount ?></p></div>
                </div>
                <?php
            }
            ?>
        </section>
    </main>

    <?php include 'view/footer.php'; ?>
</body>
</html>
