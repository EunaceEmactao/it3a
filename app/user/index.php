
<?php
require_once '../../config/config.php';

$section = $_GET['section'] ?? 'products';
$action = $_GET['action'] ?? '';

// Fetch Products
if ($section === 'products') {

    $stmt = $pdo->query("
        SELECT
            products.*,
            categories.category_name
        FROM products
        LEFT JOIN categories
            ON products.category_id = categories.category_id
        WHERE products.availability = 'available'
        ORDER BY products.product_id DESC
    ");

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    <h1>Welcome to Titit's Crispy Lechon!</h1>

    <?php if ($section === 'products'): ?>

        <h2>Our Products</h2>

        <table border="1" cellpadding="8">

            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Category</th>
                    <th>Weight Range</th>
                    <th>Price</th>
                    <th>Availability</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($products as $product): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($product['product_id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($product['category_name'] ?? 'No category') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($product['description'] ?? '') ?>
                        </td>

                        <td>
                            ₱<?= number_format((float) $product['price'], 2) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($product['availability']) ?>
                        </td>
                    
                        
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

    <a href="../auth/signout.php">Sign Out</a>

</body>

</html>
