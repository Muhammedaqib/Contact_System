<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
$total_users = $stmt->fetch()['total_users'];

$stmt = $pdo->query("SELECT COUNT(*) as total_contacts FROM contacts");
$total_contacts = $stmt->fetch()['total_contacts'];

$stmt = $pdo->query("SELECT COUNT(*) as recent_contacts FROM contacts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$recent_contacts = $stmt->fetch()['recent_contacts'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Contact Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-light">Welcome, <?php echo escape($_SESSION['username']); ?> (Admin)</span>
                <a class="nav-link" href="users.php">Manage Users</a>
                <a class="nav-link" href="contacts.php">All Contacts</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Dashboard Overview</h2>
        
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Total Users</h5>
                        <h2><?php echo $total_users; ?></h2>
                        <a href="users.php" class="text-white">Manage Users →</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Total Contacts</h5>
                        <h2><?php echo $total_contacts; ?></h2>
                        <a href="contacts.php" class="text-white">View All Contacts →</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">New Contacts (7 days)</h5>
                        <h2><?php echo $recent_contacts; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="users.php" class="btn btn-primary m-1">Manage Users</a>
                        <a href="contacts.php" class="btn btn-success m-1">View All Contacts</a>
                        <a href="../dashboard.php" class="btn btn-info m-1">Go to User Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>