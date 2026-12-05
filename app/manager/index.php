<?php
require_once '../../config/config.php';
require_once '../../functions/csv.php';

requireRole('manager');

$section = $_GET['section'] ?? 'customers';
$action = $_GET['action'] ?? '';
$export = $_GET['export'] ?? '';


if ($export !== '') {

    // Allow only Orders CSV Export
    if (!in_array($export, ['orders'], true)) {
        http_response_code(403);
        exit('Unauthorized export.');
    }

    // Export Orders
    if ($export === 'orders') {

        $stmt = $pdo->query("
            SELECT
                orders.order_id,
                customers.customer_first_name,
                customers.customer_last_name,
                categories.category_name,
                products.description,
                products.price,
                orders.order_date,
                orders.order_complete_date,
                CASE
                    WHEN orders.order_complete_date IS NULL
                    THEN 'Pending'
                    ELSE 'Completed'
                END AS status
            FROM orders
            INNER JOIN customers
                ON orders.customer_id = customers.customer_id
            INNER JOIN products
                ON orders.product_id = products.product_id
            LEFT JOIN categories
                ON products.category_id = categories.category_id
            ORDER BY orders.order_id DESC
        ");

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        exportCsv('orders', [
            'Order ID',
            'First Name',
            'Last Name',
            'Category',
            'Product Description',
            'Price',
            'Order Date',
            'Completed Date',
            'Status'
        ], $rows);
    }

}


/////////////////// EXPORT CSV //////////////////////////////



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

// Update Customer
if ($section === 'customers' && $action === 'update') {

    $customerId = (int) ($_GET['id'] ?? 0);

    //retrieve customer information
    $stmt = $pdo->prepare("
        SELECT *
        FROM customers
        WHERE customer_id = ?
    ");

    $stmt->execute([$customerId]);

    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    //update customer information
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $firstName = trim($_POST['customer_first_name'] ?? '');
        $lastName = trim($_POST['customer_last_name'] ?? '');
        $address = trim($_POST['customer_address'] ?? '');

        if ($firstName !== '' && $lastName !== '' && $address !== '') {

            $stmt = $pdo->prepare("
                UPDATE customers
                SET
                    customer_first_name = ?,
                    customer_last_name = ?,
                    customer_address = ?
                WHERE customer_id = ?
            ");

            $stmt->execute([
                $firstName,
                $lastName,
                $address,
                $customerId
            ]);

            header('Location: index.php?section=customers');
            exit;
        }
    }
}

// Fetch Categories
if ($section === 'categories') {

    $stmt = $pdo->query("
        SELECT *
        FROM categories
        ORDER BY category_id DESC
    ");

    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
}   

// Create Category
if ($section === 'categories' && $action === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $categoryName = trim($_POST['category_name'] ?? '');

        if ($categoryName !== '') {

            $stmt = $pdo->prepare("
                INSERT INTO categories (category_name)
                VALUES (?)
            ");

            $stmt->execute([$categoryName]);

            header('Location: index.php?section=categories');
            exit;
        }
    }
}
// Update Category
if ($section === 'categories' && $action === 'update') {

    $categoryId = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT *
        FROM categories
        WHERE category_id = ?
    ");

    $stmt->execute([$categoryId]);

    $category = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
        header('Location: index.php?section=categories');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $categoryName = trim($_POST['category_name'] ?? '');

        if ($categoryName !== '') {

            $stmt = $pdo->prepare("
                UPDATE categories
                SET category_name = ?
                WHERE category_id = ?
            ");

            $stmt->execute([$categoryName, $categoryId]);

            header('Location: index.php?section=categories');
            exit;
        }
    }
}

// Fetch Products
if ($section === 'products') {

    $stmt = $pdo->query("
        SELECT
            products.*,
            categories.category_name
        FROM products
        LEFT JOIN categories
            ON products.category_id = categories.category_id
        ORDER BY products.product_id DESC
    ");

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Create Product
if ($section === 'products' && $action === 'create') {

    $stmt = $pdo->query("
        SELECT *
        FROM categories
        ORDER BY category_name
    ");

    $categoryOptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $categoryId = ($_POST['category_id'] ?? '') !== '' ? (int) $_POST['category_id']: null;
        $description = trim($_POST['description'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $availability = $_POST['availability'] ?? 'available';

        if (
            $description !== '' &&
            $price !== '' &&
            is_numeric($price) &&
            (int) $price >= 0 &&
            in_array($availability, ['available', 'unavailable'], true)
        ) {

            $stmt = $pdo->prepare("
                INSERT INTO products (
                    category_id,
                    description,
                    price,
                    availability
                )
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $categoryId,
                $description,
                (int) $price,
                $availability
            ]);

            header('Location: index.php?section=products');
            exit;
        }
    }
}

// Update Product
if ($section === 'products' && $action === 'update') {

    $productId = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT *
        FROM products
        WHERE product_id = ?
    ");

    $stmt->execute([$productId]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        header('Location: index.php?section=products');
        exit;
    }

    $stmt = $pdo->query("
        SELECT *
        FROM categories
        ORDER BY category_name
    ");

    $categoryOptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $categoryId = ($_POST['category_id'] ?? '') !== ''? (int) $_POST['category_id']: null;
        $description = trim($_POST['description'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $availability = $_POST['availability'] ?? 'available';

        if (
            $description !== '' &&
            $price !== '' &&
            is_numeric($price) &&
            (int) $price >= 0 &&
            in_array($availability, ['available', 'unavailable'], true)
        ) {

            $stmt = $pdo->prepare("
                UPDATE products
                SET
                    category_id = ?,
                    description = ?,
                    price = ?,
                    availability = ?
                WHERE product_id = ?
            ");

            $stmt->execute([
                $categoryId,
                $description,
                (int) $price,
                $availability,
                $productId
            ]);

            header('Location: index.php?section=products');
            exit;
        }
    }
}
// Fetch Orders
if ($section === 'orders') {

    $stmt = $pdo->query("
        SELECT
            orders.order_id,
            orders.order_date,
            orders.order_complete_date,
            customers.customer_first_name,
            customers.customer_last_name,
            products.description,
            products.price,
            categories.category_name
        FROM orders

        INNER JOIN customers
            ON orders.customer_id = customers.customer_id

        INNER JOIN products
            ON orders.product_id = products.product_id

        LEFT JOIN categories
            ON products.category_id = categories.category_id

        ORDER BY orders.order_id DESC
    ");

    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Create Order
if ($section === 'orders' && $action === 'create') {

    // Fetch customers
    $stmt = $pdo->query("
        SELECT
            customer_id,
            customer_first_name,
            customer_last_name
        FROM customers
        ORDER BY customer_last_name
    ");

    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch available products
    $stmt = $pdo->query("
        SELECT
            products.product_id,
            products.description,
            products.price,
            categories.category_name
        FROM products
        LEFT JOIN categories
            ON products.category_id = categories.category_id
        WHERE products.availability = 'available'
        ORDER BY categories.category_name
    ");

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $customerId = (int) ($_POST['customer_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);

        if ($customerId > 0 && $productId > 0) {

            $stmt = $pdo->prepare("
                SELECT product_id
                FROM products
                WHERE product_id = ?
                AND availability = 'available'
            ");

            $stmt->execute([$productId]);

            if ($stmt->fetch()) {

                $stmt = $pdo->prepare("
                    INSERT INTO orders (
                        customer_id,
                        product_id
                    )
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $customerId,
                    $productId
                ]);

                header('Location: index.php?section=orders');
                exit;
            }
        }
    }
}

// Complete Order
if ($section === 'orders' && $action === 'complete') {

    $orderId = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        UPDATE orders
        SET order_complete_date = CURRENT_TIMESTAMP
        WHERE order_id = ?
        AND order_complete_date IS NULL
    ");

    $stmt->execute([$orderId]);

    header('Location: index.php?section=orders');
    exit;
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
    <h1>Welcome Manager!</h1>
    <a href="../auth/signout.php">Sign Out</a>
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
<?php elseif($action==='update'): ?>

    <h2>Update Customer</h2>
    <h2><?=  htmlspecialchars($customer['customer_first_name'])?></h2>

     <form method="POST">

        <p>
            <label>First Name</label><br>
            <input
                type="text"
                name="customer_first_name"
                value="<?= htmlspecialchars($customer['customer_first_name']) ?>"
                required
            >
        </p>

        <p>
            <label>Last Name</label><br>
            <input
                type="text"
                name="customer_last_name"
                value="<?= htmlspecialchars($customer['customer_last_name']) ?>"
                required
            >
        </p>

        <p>
            <label>Address</label><br>
            <input
                type="text"
                name="customer_address"
                value="<?= htmlspecialchars($customer['customer_address']) ?>"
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
                <th>Actions</th>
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
            
                    <td>
                    <a href="index.php?section=customers&action=update&id=<?= $customer['customer_id'] ?>">
                        Edit
                    </a>
                    |
               
                      <a>Delete</a>
                    
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>
<?php endif; ?>





<?php if ($section === 'categories'): ?>

    <h2>Categories</h2>
    <a href="index.php?section=categories&action=create">
    Add Category
    </a>

    
<?php if ($action === 'create'): ?>

    <h3>Add Category</h3>

    <form method="POST">

        <label>Category Name</label><br>

        <input type="text"
            name="category_name"
            required
        />

        <button type="submit">Save</button>

        <a href="index.php?section=categories">
            Cancel
        </a>

    </form>

    <?php elseif ($action === 'update' && isset($category)): ?>

    <h3>Update Category</h3>

    <form method="POST">

        <input
            type="text"
            name="category_name"
            value="<?= htmlspecialchars($category['category_name']) ?>"
            required
        >

        <button type="submit">Save</button>

        <a href="index.php?section=categories">Cancel</a>

    </form>
<?php else: ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Category ID</th>
                <th>Category Name</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= htmlspecialchars($category['category_id']) ?></td>
                    <td><?= htmlspecialchars($category['category_name']) ?></td>
                    <td><?= htmlspecialchars($category['category_created_at'] ?? '') ?></td>
                
                <td>
                <a href="index.php?section=categories&action=update&id=<?= $category['category_id'] ?>">
                  Edit </a>
                |
                <a>Delete</a>
            </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
<?php endif; ?>





<?php if ($section === 'products'): ?>

    <h2>Products</h2>
    <a href="index.php?section=products&action=create">
    Add Product
    </a>

    <?php if ($action === 'create'): ?>

    <h3>Add Product</h3>

    <form method="POST">

        <p>
            <label>Category</label><br>

            <select name="category_id">
                <option value="">-- Select Category --</option>

                <?php foreach ($categoryOptions as $category): ?>

                    <option value="<?= $category['category_id'] ?>">
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Description / Weight Range</label><br>

            <input
                type="text"
                name="description"  
                required
            >
        </p>

        <p>
            <label>Price</label><br>

            <input
                type="number"
                name="price"
                min="0"
                step="1"
                required
            >
        </p>

        <p>
            <label>Availability</label><br>

            <select name="availability">

                <option value="available">Available</option>

                <option value="unavailable">Unavailable</option>

            </select>
        </p>

        <button type="submit">Save</button>

        <a href="index.php?section=products">Cancel</a>

    </form>

<?php elseif ($action === 'update'): ?>

    <h3>Update Product</h3>

    <form method="POST">

        <p>
            <label>Category</label><br>

            <select name="category_id">
                <option value="">-- Select Category --</option>

                <?php foreach ($categoryOptions as $category): ?>

                    <option
                        value="<?= $category['category_id'] ?>"
                        <?= $product['category_id'] == $category['category_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Description / Weight Range</label><br>

            <input
                type="text"
                name="description"
                value="<?= htmlspecialchars($product['description']) ?>"
                required
            >
        </p>

        <p>
            <label>Price</label><br>

            <input
                type="number"
                name="price"
                value="<?= $product['price'] ?>"
                min="0"
                step="1"
                required
            >
        </p>

        <p>
            <label>Availability</label><br>

            <select name="availability">

                <option value="available"
                    <?= $product['availability'] === 'available' ? 'selected' : '' ?>>
                    Available
                </option>

                <option value="unavailable"
                    <?= $product['availability'] === 'unavailable' ? 'selected' : '' ?>>
                    Unavailable
                </option>

            </select>
        </p>

        <button type="submit">Update</button>

        <a href="index.php?section=products">Cancel</a>

    </form>
    
<?php else: ?>

    <table border="1" cellpadding="8">

        <thead>
            <tr>
                <th>Product ID</th>
                <th>Category</th>
                <th>Weight Range</th>
                <th>Price</th>
                <th>Availability</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($products as $product): ?>

                <tr>
                    <td><?= htmlspecialchars($product['product_id']) ?></td>

                    <td>
                        <?= htmlspecialchars($product['category_name'] ?? 'No category') ?>
                    </td>

                    <td><?= htmlspecialchars($product['description'] ?? '') ?></td>

                    <td>₱<?= number_format((float) $product['price'], 2) ?></td>

                    <td><?= htmlspecialchars($product['availability']) ?></td>

                    <td><?= htmlspecialchars($product['product_created_at'] ?? '') ?></td>
                    <td>
                    <a href="index.php?section=products&action=update&id=<?= $product['product_id'] ?>">
                    Edit
                    </a>
                     |
                <a>Delete</a>
            </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

<?php endif; ?>
<?php endif; ?>


<?php if ($section === 'orders'): ?>

    <h2>Orders</h2>
    <a href="index.php?export=orders">
    Export Orders CSV
</a>
<p>
    <a href="index.php?section=orders&action=create">
    Create Order
</a>
</p>
<?php if ($action === 'create'): ?>

    <h3>Create Order</h3>

    <form method="POST">

        <p>
            <label>Customer</label><br>

            <select name="customer_id" required>

                <option value="">-- Select Customer --</option>

                <?php foreach ($customers as $customer): ?>

                    <option value="<?= $customer['customer_id'] ?>">

                        <?= htmlspecialchars(
                            $customer['customer_first_name'] . ' ' .
                            $customer['customer_last_name']
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Product</label><br>

            <select name="product_id" required>

                <option value="">-- Select Product --</option>

                <?php foreach ($products as $product): ?>

                    <option value="<?= $product['product_id'] ?>">

                        <?= htmlspecialchars(
                            ($product['category_name'] ?? 'Uncategorized') .
                            ' - ' . ($product['description'] ?? '') .
                            ' - ₱' . number_format((float) $product['price'], 2)
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </p>

        <button type="submit">Place Order</button>

        <a href="index.php?section=orders">Cancel</a>

    </form>
<?php else: ?>

    <table border="1" cellpadding="8">

        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Price</th>
                <th>Order Date</th>
                <th>Completed Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($orders as $order): ?>

                <tr>

                    <td><?= htmlspecialchars($order['order_id']) ?></td>

                    <td>
                        <?= htmlspecialchars(
                            $order['customer_first_name'] . ' ' .
                            $order['customer_last_name']
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            ($order['category_name'] ?? 'Uncategorized') .
                            ' - ' . ($order['description'] ?? '')
                        ) ?>
                    </td>

                    <td>₱<?= number_format((float) $order['price'], 2) ?></td>

                    <td><?= htmlspecialchars($order['order_date']) ?></td>

                    <td><?= htmlspecialchars($order['order_complete_date'] ?? 'Not completed') ?></td>

                    <td>
                        <?= $order['order_complete_date'] !== null
                            ? 'Completed'
                            : 'Pending' ?>
                    </td>

              

                <td>

    <?php if ($order['order_complete_date'] === null): ?>

        <a
            href="index.php?section=orders&action=complete&id=<?= $order['order_id'] ?>"
            onclick="return confirm('Mark this order as completed?');"
        >
            Complete
        </a>

    <?php else: ?>

        Completed

    <?php endif; ?>

</td>
        </tr>     
         <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>
<?php endif; ?>

</body>
</html>