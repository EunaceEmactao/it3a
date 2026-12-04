<?php
require_once '../../config/config.php';

$section = $_GET['section'] ?? 'customers';
$action = $_GET['action'] ?? '';


// Fetch Customers
if ($section === 'customers') {

    $stmt = $pdo->query("
        SELECT *
        FROM customers
        ORDER BY customer_id DESC
    ");

    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Create Customer
if ($section === 'customers' && $action === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $firstName = trim($_POST['customer_first_name'] ?? '');
        $lastName = trim($_POST['customer_last_name'] ?? '');
        $address = trim($_POST['customer_address'] ?? '');

        if ($firstName !== '' && $lastName !== '' && $address !== '') {

            $stmt = $pdo->prepare("
                INSERT INTO customers (
                    customer_first_name,
                    customer_last_name,
                    customer_address
                )
                VALUES (?, ?, ?)
            ");

            $stmt->execute([
                $firstName,
                $lastName,
                $address
            ]);
            //$_SESSION['alert'] = 'Customer Saved Successfully';
            header('Location: index.php?section=customers');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titit's Crispy Lechon</title>
</head>
<body>
    <h1>Lechon Ordering System</h1>

<nav>
    <a href="index.php?section=customers">Customers |</a> 
    <a href="index.php?section=categories">Categories |</a> 
    <a href="index.php?section=products">Products |</a> 
    <a href="index.php?section=orders">Orders |</a>
</nav>

<hr>

<?php if ($section === 'customers'): ?>

    <h2>Customers</h2>
    <p>
    <a href="index.php?section=customers&action=create">
        Add Customer
    </a>
</p>
<?php if ($action === 'create'): ?>

    <h3>Add Customer</h3>

    <form method="POST">

        <p>
            <label>First Name</label><br>
            <input
                type="text"
                name="customer_first_name"
                required
            >
        </p>

        <p>
            <label>Last Name</label><br>
            <input
                type="text"
                name="customer_last_name"
                required
            >
        </p>

        <p>
            <label>Address</label><br>
            <input
                type="text"
                name="customer_address"
                required
            >
        </p>

        <button type="submit">Save</button>

        <a href="index.php?section=customers">
            Cancel
        </a>

    </form>

<?php else: ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Address</th>
                <th>Created At</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= htmlspecialchars($customer['customer_id']) ?></td>
                    <td><?= htmlspecialchars($customer['customer_first_name']) ?></td>
                    <td><?= htmlspecialchars($customer['customer_last_name']) ?></td>
                    <td><?= htmlspecialchars($customer['customer_address']) ?></td>
                    <td><?= htmlspecialchars($customer['customer_created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
<?php endif; ?>
</body>
</html>