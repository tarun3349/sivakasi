<?php
require_once '../config/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$pdo = getConnection();

// Get statistics
$stats = [];

// Total products
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$stats['products'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total customers
$stmt = $pdo->query("SELECT COUNT(*) as count FROM customers");
$stats['customers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
$stats['orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Pending orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
$stats['pending_orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Recent orders
$stmt = $pdo->query("
    SELECT o.*, c.name as customer_name, c.mobile 
    FROM orders o 
    JOIN customers c ON o.customer_id = c.id 
    ORDER BY o.order_date DESC 
    LIMIT 10
");
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .admin-header {
            background: rgba(255, 255, 255, 0.95);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-header h1 {
            color: #333;
            font-size: 1.5rem;
        }
        
        .admin-nav {
            display: flex;
            gap: 1rem;
        }
        
        .admin-nav a {
            color: #667eea;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .admin-nav a:hover {
            background: #667eea;
            color: white;
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-card.products i { color: #4CAF50; }
        .stat-card.customers i { color: #2196F3; }
        .stat-card.orders i { color: #FF9800; }
        .stat-card.pending i { color: #F44336; }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .recent-orders {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .recent-orders h2 {
            color: #333;
            margin-bottom: 1rem;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-info h4 {
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .order-info p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .order-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d1ecf1; color: #0c5460; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #d1ecf1; color: #0c5460; }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .action-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
        }
        
        .action-card a {
            text-decoration: none;
            color: #333;
        }
        
        .action-card i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #667eea;
        }
        
        .action-card h3 {
            margin-bottom: 0.5rem;
        }
        
        .action-card p {
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1><i class="fas fa-fire"></i> KTS Crackers Admin</h1>
        <div class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="products.php"><i class="fas fa-box"></i> Products</a>
            <a href="categories.php"><i class="fas fa-tags"></i> Categories</a>
            <a href="customers.php"><i class="fas fa-users"></i> Customers</a>
            <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card products">
                <i class="fas fa-box"></i>
                <div class="stat-number"><?php echo $stats['products']; ?></div>
                <div class="stat-label">Total Products</div>
            </div>
            
            <div class="stat-card customers">
                <i class="fas fa-users"></i>
                <div class="stat-number"><?php echo $stats['customers']; ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            
            <div class="stat-card orders">
                <i class="fas fa-shopping-cart"></i>
                <div class="stat-number"><?php echo $stats['orders']; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            
            <div class="stat-card pending">
                <i class="fas fa-clock"></i>
                <div class="stat-number"><?php echo $stats['pending_orders']; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
        </div>
        
        <div class="recent-orders">
            <h2><i class="fas fa-clock"></i> Recent Orders</h2>
            <?php if (empty($recent_orders)): ?>
                <p>No recent orders found.</p>
            <?php else: ?>
                <?php foreach ($recent_orders as $order): ?>
                    <div class="order-item">
                        <div class="order-info">
                            <h4>Order #<?php echo htmlspecialchars($order['order_id']); ?></h4>
                            <p><?php echo htmlspecialchars($order['customer_name']); ?> - <?php echo htmlspecialchars($order['mobile']); ?></p>
                            <p>₹<?php echo number_format($order['total_amount'], 2); ?> - <?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></p>
                        </div>
                        <div class="order-status status-<?php echo $order['status']; ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="quick-actions">
            <div class="action-card">
                <a href="products.php?action=add">
                    <i class="fas fa-plus"></i>
                    <h3>Add Product</h3>
                    <p>Add new product to inventory</p>
                </a>
            </div>
            
            <div class="action-card">
                <a href="categories.php?action=add">
                    <i class="fas fa-tag"></i>
                    <h3>Add Category</h3>
                    <p>Create new product category</p>
                </a>
            </div>
            
            <div class="action-card">
                <a href="customers.php">
                    <i class="fas fa-user-plus"></i>
                    <h3>Manage Customers</h3>
                    <p>View and manage customers</p>
                </a>
            </div>
            
            <div class="action-card">
                <a href="orders.php">
                    <i class="fas fa-list"></i>
                    <h3>View All Orders</h3>
                    <p>Manage all orders</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>