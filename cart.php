<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - TechShop</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation (same as index.php) -->
    <?php include 'partials/navbar.php'; ?>
    
    <main class="section">
        <h1 class="section-title">Your Shopping Cart</h1>
        
        <div id="cartContainer">
            <div id="emptyCart" style="display: none; text-align: center; padding: 3rem;">
                <i class="fas fa-shopping-cart fa-5x" style="color: #ccc; margin-bottom: 1rem;"></i>
                <h2>Your cart is empty</h2>
                <p>Add some products to get started!</p>
                <a href="index.php" class="btn btn-primary">Continue Shopping</a>
            </div>
            
            <div id="cartContent" style="display: none;">
                <div class="cart-items" id="cartItems">
                    <!-- Cart items loaded via JavaScript -->
                </div>
                
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">$0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span id="shipping">$10.00</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>
                    
                    <button id="checkoutBtn" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                        Proceed to Checkout
                    </button>
                </div>
            </div>
        </div>
    </main>
    
    <script>
        const currentUser = <?php echo isset($_SESSION['user_id']) ? json_encode([
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role'],
            'full_name' => $_SESSION['full_name']
        ]) : 'null'; ?>;
        const API_BASE_URL = 'http://localhost/techshop-electronics/api';
    </script>
    
    <script src="js/main.js"></script>
    <script src="js/cart.js"></script>
</body>
</html>