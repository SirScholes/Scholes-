<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - Electronics Store</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">TechShop</a>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link active"><i class="fas fa-home"></i> Home</a>
                <a href="#products" class="nav-link"><i class="fas fa-laptop"></i> Products</a>
                <a href="#categories" class="nav-link"><i class="fas fa-list"></i> Categories</a>
                
                <div class="dropdown">
                    <a href="#" class="nav-link"><i class="fas fa-user"></i> Account</a>
                    <div class="dropdown-content" id="accountDropdown">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <span style="padding: 10px; display: block;">Welcome, <?php echo $_SESSION['username']; ?></span>
                            <a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a>
                            <a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a>
                            <?php if($_SESSION['role'] == 'admin'): ?>
                                <a href="admin.php"><i class="fas fa-cog"></i> Admin</a>
                            <?php endif; ?>
                            <a href="api/auth/logout.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <?php else: ?>
                            <a href="#" id="loginLink"><i class="fas fa-sign-in-alt"></i> Login</a>
                            <a href="#" id="registerLink"><i class="fas fa-user-plus"></i> Register</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <a href="cart.php" class="nav-link cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </a>
            </div>
            
            <div class="search-box">
                <form action="search.php" method="GET">
                    <input type="text" name="q" id="searchInput" placeholder="Search products...">
                    <button type="submit" id="searchBtn"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1>Welcome to TechShop</h1>
            <p>Your one-stop destination for the latest electronics</p>
            <a href="#products" class="btn btn-primary">Shop Now</a>
        </div>
    </header>

    <!-- Categories Section -->
    <section id="categories" class="section">
        <h2 class="section-title">Shop by Category</h2>
        <div class="categories-grid" id="categoriesContainer">
            <!-- Loading message -->
            <div id="categoriesLoading">Loading categories...</div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="section">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <div class="filter-container">
                <select id="categoryFilter" class="filter-select">
                    <option value="">All Categories</option>
                </select>
                <select id="sortFilter" class="filter-select">
                    <option value="newest">Newest First</option>
                    <option value="price_low">Price: Low to High</option>
                    <option value="price_high">Price: High to Low</option>
                </select>
            </div>
        </div>
        <div class="products-grid" id="productsContainer">
            <!-- Loading message -->
            <div id="productsLoading">Loading products...</div>
        </div>
        <div class="pagination" id="pagination">
            <!-- Pagination will be loaded here -->
        </div>
    </section>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Login</h2>
            <form id="loginForm">
                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            <p class="auth-switch">Don't have an account? <a href="#" id="switchToRegister">Register</a></p>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Register</h2>
            <form id="registerForm">
                <div class="form-group">
                    <label for="registerFullName">Full Name</label>
                    <input type="text" id="registerFullName" required>
                </div>
                <div class="form-group">
                    <label for="registerUsername">Username</label>
                    <input type="text" id="registerUsername" required>
                </div>
                <div class="form-group">
                    <label for="registerEmail">Email</label>
                    <input type="email" id="registerEmail" required>
                </div>
                <div class="form-group">
                    <label for="registerPassword">Password</label>
                    <input type="password" id="registerPassword" required>
                </div>
                <div class="form-group">
                    <label for="registerConfirmPassword">Confirm Password</label>
                    <input type="password" id="registerConfirmPassword" required>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
            <p class="auth-switch">Already have an account? <a href="#" id="switchToLogin">Login</a></p>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>TechShop</h3>
                <p>Your trusted electronics store since 2026</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="index.php#products">Products</a>
                <a href="index.php#categories">Categories</a>
                <a href="cart.php">Cart</a>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Email: support@techshop.com</p>
                <p>Phone: (555) 123-4567</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 TechShop Electronics. All rights reserved.</p>
        </div>
    </footer>

    <!-- Debug Info (remove in production) -->
    <div style="position: fixed; bottom: 10px; right: 10px; background: #f8f9fa; padding: 10px; border-radius: 5px; font-size: 12px;">
        Session: <?php echo isset($_SESSION['user_id']) ? 'Logged in' : 'Not logged in'; ?>
    </div>

    <script>
        // Set API base URL
        const API_BASE_URL = window.location.origin + '/techshop-electronics/api';
        
        // Pass PHP session data to JavaScript
        const currentUser = <?php 
            if(isset($_SESSION['user_id'])) {
                echo json_encode([
                    'id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username'],
                    'email' => $_SESSION['email'],
                    'role' => $_SESSION['role'],
                    'full_name' => $_SESSION['full_name'] ?? ''
                ]);
            } else {
                echo 'null';
            }
        ?>;
        
        // Debug info
        console.log('API Base URL:', API_BASE_URL);
        console.log('Current User:', currentUser);
    </script>
    
    <!-- Load JavaScript files -->
    <script src="js/main.js"></script>
    <script src="js/auth.js"></script>
</body>
</html>