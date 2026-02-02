<?php
session_start();
$product_id = $_GET['id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - TechShop</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <?php include 'partials/navbar.php'; ?>
    
    <main class="section">
        <div id="productDetail" class="product-detail">
            <!-- Product details loaded via JavaScript -->
        </div>
    </main>
    
    <script>
        const productId = <?php echo $product_id; ?>;
        const currentUser = <?php echo isset($_SESSION['user_id']) ? json_encode([
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role'],
            'full_name' => $_SESSION['full_name']
        ]) : 'null'; ?>;
        const API_BASE_URL = 'http://localhost/techshop-electronics/api';
    </script>
    
    <script src="js/product.js"></script>
</body>
</html>