<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
requireAdmin();

$transactions = getAllTransactions($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - MediQuick</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 MediQuick</h1>
                    <p class="tagline">Transaction History</p>
                </div>
                <nav class="nav">
                    <a href="admin_dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_pharmacists.php" class="nav-btn">Manage Pharmacists</a>
                    <a href="transactions.php" class="nav-btn active">Transactions</a>
                    <a href="admin_inventory.php" class="nav-btn">Inventory</a>
                    <a href="logout.php" class="nav-btn logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <section class="page">
            <div class="container">
                <h2>Transaction History</h2>

                <div class="transactions-table">
                    <div class="table-header">
                        <div>Order ID</div>
                        <div>Customer</div>
                        <div>Contact</div>
                        <div>Items</div>
                        <div>Total</div>
                        <div>Date</div>
                    </div>
                    <div class="table-body">
                        <?php foreach ($transactions as $transaction): ?>
                        <div class="table-row">
                            <div>#<?php echo $transaction['id']; ?></div>
                            <div>
                                <strong><?php echo htmlspecialchars($transaction['customer_name']); ?></strong>
                                <br><small><?php echo htmlspecialchars($transaction['customer_address']); ?></small>
                            </div>
                            <div>
                                <div>📞 <?php echo htmlspecialchars($transaction['customer_phone']); ?></div>
                                <?php if ($transaction['customer_email']): ?>
                                <div>✉️ <?php echo htmlspecialchars($transaction['customer_email']); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="items-list">
                                <?php echo htmlspecialchars($transaction['items'] ?: 'No items'); ?>
                            </div>
                            <div class="transaction-total">
                                $<?php echo number_format($transaction['total_amount'], 2); ?>
                            </div>
                            <div>
                                <?php echo date('M j, Y', strtotime($transaction['order_date'])); ?>
                                <br><small><?php echo date('g:i A', strtotime($transaction['order_date'])); ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <?php if (empty($transactions)): ?>
                        <div class="table-row">
                            <div colspan="6" class="no-data">No transactions found.</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>