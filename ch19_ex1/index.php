<?php
require_once('database.php');
require_once('product_db.php');

$delete_message = '';
$insert_message = '';

if (isset($_POST['delete_product'])) {
    $product_name = $_POST['product_name'] ?? '';
    if (!empty($product_name)) {
        $product_to_delete = ProductDB::getProductByName($product_name);
        if ($product_to_delete) {
            $delete_result = ProductDB::deleteProduct($product_to_delete['productID']);
            if ($delete_result > 0) {
                $delete_message = "Product '$product_name' was deleted successfully.";
            } else {
                $delete_message = "Error: Product '$product_name' was not deleted.";
            }
        } else {
            $delete_message = "⚠️ Product '$product_name' not found for deletion.";
        }
    }
}

if (isset($_POST['add_product'])) {
    $category_id = $_POST['category_id'] ?? 1;
    $code = $_POST['product_code'] ?? '';
    $name = $_POST['product_name'] ?? '';
    $price = $_POST['product_price'] ?? 0;

    if (!empty($code) && !empty($name)) {
        try {
            $insert_result = ProductDB::addProduct($category_id, $code, $name, $price);
            $insert_message = "Product '$name' was added successfully.";
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $insert_message = "Error: Product code '$code' already exists.";
            } else {
                $insert_message = "Error adding product: " . $e->getMessage();
            }
        }
    } else {
        $insert_message = "Please fill in all required fields.";
    }
}

$guitars_category_id = 1;
$products = ProductDB::getProductsByCategory($guitars_category_id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .message { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .warning { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-section { background: #f8f9fa; padding: 15px; margin: 20px 0; border-radius: 5px; }
        .form-group { margin: 10px 0; }
        label { display: inline-block; width: 120px; font-weight: bold; }
        input[type="text"], input[type="number"] { padding: 5px; width: 200px; }
        button { padding: 8px 15px; margin: 5px; cursor: pointer; }
        .delete-btn { background: #dc3545; color: white; border: none; }
        .add-btn { background: #28a745; color: white; border: none; }
    </style>
</head>
<body>
    <h1>Product Management</h1>
    <hr></hr>

    <?php if ($delete_message): ?>
        <div class="message <?php echo strpos($delete_message, ' ') !== false ? 'success' : (strpos($delete_message, ' ') !== false ? 'error' : 'warning'); ?>">
            <?php echo $delete_message; ?>
        </div>
    <?php endif; ?>

    <?php if ($insert_message): ?>
        <div class="message <?php echo strpos($insert_message, ' ') !== false ? 'success' : (strpos($insert_message, ' ') !== false ? 'error' : 'warning'); ?>">
            <?php echo $insert_message; ?>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <h2>Add New Product</h2>
        <form method="post">
            <div class="form-group">
                <label for="category_id">Category ID:</label>
                <input type="number" id="category_id" name="category_id" value="1" required>
                <small>(1=Guitars, 2=Basses, 3=Drums)</small>
            </div>
            <div class="form-group">
                <label for="product_code">Product Code:</label>
                <input type="text" id="product_code" name="product_code" required>
            </div>
            <div class="form-group">
                <label for="product_name">Product Name:</label>
                <input type="text" id="product_name" name="product_name" required>
            </div>
            <div class="form-group">
                <label for="product_price">Price:</label>
                <input type="number" id="product_price" name="product_price" step="0.01" required>
            </div>
            <button type="submit" name="add_product" class="add-btn">Add Product</button>
        </form>
    </div>
    <hr></hr>

    <div class="form-section">
        <h2>Delete Product</h2>
        <form method="post">
            <div class="form-group">
                <label for="delete_product_name">Product Name:</label>
                <input type="text" id="delete_product_name" name="product_name" placeholder="Enter product name to delete" required>
            </div>
            <button type="submit" name="delete_product" class="delete-btn">Delete Product</button>
        </form>
    </div>
    <hr></hr>

    <h2>Products in Guitars Category (Category ID: <?php echo $guitars_category_id; ?>)</h2>
    
    <?php if (count($products) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>List Price</th>
                    <th>Category ID</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['productID']); ?></td>
                        <td><?php echo htmlspecialchars($product['productCode']); ?></td>
                        <td><?php echo htmlspecialchars($product['productName']); ?></td>
                        <td>$<?php echo number_format($product['listPrice'], 2); ?></td>
                        <td><?php echo htmlspecialchars($product['categoryID']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><strong>Total:</strong> <?php echo count($products); ?> products</p>
    <?php else: ?>
        <p>No products found in the Guitars category.</p>
    <?php endif; ?>

    <!-- Nút refresh -->
    <div style="margin-top: 30px;">
        <a href="index.php" style="padding: 10px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;">
            Refresh Page
        </a>
    </div>
</body>
</html>