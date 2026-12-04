<?php
// ── 1. Connect ──────────────────────────────────────────────
require __DIR__ . '/db.php';

// ── 2. Query ────────────────────────────────────────────────
// Customer List Query
$customerSql = "
    SELECT
        CustomerID,
        FirstName,
        LastName,
        Email,
        Phone,
        City,
        State
    FROM Customers
    ORDER BY LastName, FirstName
";

try {
    $customerStmt = $pdo->prepare($customerSql);
    $customerStmt->execute();
    $customers = $customerStmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $customers = [];
}
// Customer Orders with Payment Details
$sql = 'SELECT c.FirstName,
               c.LastName,
               o.OrderDate,
               o.OrderStatus,
               p.PaymentMethod,
               p.Amount,
               p.PaymentStatus
        FROM Customers c
        INNER JOIN Orders o
            ON c.CustomerID = o.CustomerID
        INNER JOIN Payment p
            ON o.OrderID = p.OrderID
        ORDER BY o.OrderDate DESC';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $orders = [];
    $error = 'Could not load order history. Please try again.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Customers and Orders | Baseball Card Shop</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 2rem;
    color: #333;
}

h1 {
    color: #1b5e20;
}

table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 1rem;
}

th {
    background: #0d47a1;
    color: white;
    padding: .5rem 1rem;
    text-align: left;
}

td {
    padding: .5rem 1rem;
    border-bottom: 1px solid #ddd;
}

tr:nth-child(even) {
    background: #f5f5f5;
}

.no-results {
    color: #888;
    font-style: italic;
    margin-top: 1rem;
}

.error {
    color: #c0392b;
    background: #fdf2f2;
    padding: .75rem;
}
</style>
</head>

<body>
<h1>Customer List</h1>

<p>
    <a href="insert.php">Add New Customer</a>
</p>
<h2>Customer Order History</h2>
<?php if (isset($_GET['added'])): ?>
    <p style="color:green;">
        Customer added successfully!
    </p>
<?php endif; ?>

<?php if (!empty($customers)): ?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Location</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($customers as $customer): ?>
        <tr>
            <td><?= htmlspecialchars($customer['CustomerID']) ?></td>

            <td>
                <?= htmlspecialchars(
                    $customer['FirstName'] . ' ' .
                    $customer['LastName']
                ) ?>
            </td>

            <td><?= htmlspecialchars($customer['Email']) ?></td>

            <td><?= htmlspecialchars($customer['Phone']) ?></td>

            <td>
                <?= htmlspecialchars(
                    $customer['City'] . ', ' .
                    $customer['State']
                ) ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php else: ?>
    <p class="no-results">No customers found.</p>
<?php endif; ?>

<hr>
<p>Showing all customer orders with payment details.</p>

<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>

<?php elseif (empty($orders)): ?>
    <p class="no-results">No orders found.</p>

<?php else: ?>
    <p><?= count($orders) ?> order(s) found.</p>

    <table>
        <thead>
            <tr>
                <th>Customer</th>
                <th>Order Date</th>
                <th>Order Status</th>
                <th>Payment Method</th>
                <th>Amount</th>
                <th>Payment Status</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($orders as $row): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['OrderDate']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['OrderStatus']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['PaymentMethod']) ?>
                    </td>
                    <td>
                        $<?= htmlspecialchars(number_format($row['Amount'], 2)) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['PaymentStatus']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

</body>
</html>
