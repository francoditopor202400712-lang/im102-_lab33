<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
requireLogin();

$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$sql = "
SELECT
    p.id,
    p.name,
    p.description,
    p.price,
    p.stock,
    c.name AS category,
    s.name AS supplier
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN suppliers s ON p.supplier_id = s.id
WHERE 1=1
";

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

if (!empty($category)) {
    $category = mysqli_real_escape_string($conn, $category);
    $sql .= " AND c.name = '$category'";
}

$sql .= " ORDER BY p.id";

$result = mysqli_query($conn, $sql);

$categories = mysqli_query(
    $conn,
    "SELECT DISTINCT name FROM categories ORDER BY name"
);

$stats_sql = "
SELECT
    COUNT(*) AS total_products,
    SUM(stock) AS total_stock,
    SUM(price * stock) AS total_value,
    SUM(CASE WHEN stock < 20 THEN 1 ELSE 0 END) AS low_stock
FROM products p
JOIN categories c ON p.category_id = c.id
WHERE 1=1
";

if (!empty($search)) {
    $stats_sql .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

if (!empty($category)) {
    $stats_sql .= " AND c.name = '$category'";
}

$stats = mysqli_fetch_assoc(mysqli_query($conn, $stats_sql));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Product Inventory System</h1>

    <a href="add.php" class="add-btn">+ Add Product</a>

    <a href="report.php" class="add-btn">
        Reports
    </a>

    <br><br>

    <div class="cards">

        <div class="card">
            <h3>Total Products</h3>
            <p><?php echo $stats['total_products']; ?></p>
        </div>

        <div class="card">
            <h3>Total Stock</h3>
            <p><?php echo $stats['total_stock']; ?></p>
        </div>

        <div class="card">
            <h3>Inventory Value</h3>
            <p>₱<?php echo number_format($stats['total_value'], 2); ?></p>
        </div>

        <div class="card">
            <h3>Low Stock Items</h3>
            <p><?php echo $stats['low_stock']; ?></p>
        </div>

    </div>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search product..."
            value="<?php echo $search; ?>"
        >

        <select name="category">

            <option value="">All Categories</option>

            <?php while($cat = mysqli_fetch_assoc($categories)) { ?>

                <option
                    value="<?php echo $cat['name']; ?>"
                    <?php
                    if($category == $cat['name'])
                    {
                        echo "selected";
                    }
                    ?>
                >
                    <?php echo $cat['name']; ?>
                </option>

            <?php } ?>

        </select>

        <button type="submit">Filter</button>

    </form>

    <br>

    <table>

        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Supplier</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr <?php if($row['stock'] < 20) echo 'style="background:#ffcccc;"'; ?>>

            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td>₱<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['supplier']; ?></td>

            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">
                    Edit
                </a>
                |

                <a
                    href="delete.php?id=<?php echo $row['id']; ?>"
                    onclick="return confirm('Are you sure you want to delete this product?');"
                >
                    Delete
                </a>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>