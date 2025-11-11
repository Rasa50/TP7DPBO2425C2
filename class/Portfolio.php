<?php
require_once __DIR__ . '/../config/db.php';

class Portfolio {
    private $conn;
    private $table = "portfolios";

    public function __construct() {
        $this->conn = (new Database())->conn;
    }

    // Create a buy transaction
    public function buyAsset($investor_id, $asset_id, $quantity, $purchase_price, $purchase_date) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (investor_id, asset_id, quantity, purchase_price, purchase_date) VALUES (:inv, :asset, :qty, :price, :pdate)");
        return $stmt->execute([
            ':inv'=>$investor_id,
            ':asset'=>$asset_id,
            ':qty'=>$quantity,
            ':price'=>$purchase_price,
            ':pdate'=>$purchase_date
        ]);
    }

    // Read portfolio by investor (JOIN assets to get asset_name)
    public function getPortfolioByInvestor($investor_id) {
        $query = "SELECT p.transaction_id, p.investor_id, p.asset_id, a.asset_name, p.quantity, p.purchase_price, p.purchase_date
                  FROM {$this->table} p
                  JOIN assets a ON p.asset_id = a.asset_id
                  WHERE p.investor_id = :inv
                  ORDER BY p.purchase_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':inv'=>$investor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Read all transactions (admin view)
    public function readAll() {
        $query = "SELECT p.transaction_id, i.name as investor_name, a.asset_name, p.quantity, p.purchase_price, p.purchase_date
                  FROM {$this->table} p
                  JOIN investors i ON p.investor_id = i.investor_id
                  JOIN assets a ON p.asset_id = a.asset_id
                  ORDER BY p.purchase_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteTransaction($transaction_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE transaction_id = :tid");
        return $stmt->execute([':tid'=>$transaction_id]);
    }
}
?>
