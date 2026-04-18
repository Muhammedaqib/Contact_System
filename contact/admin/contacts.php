<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$contacts = getAllContacts($pdo, $search);

// Handle contact deletion
if (isset($_GET['delete'])) {
    $contact_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->execute([$contact_id]);
    redirect('contacts.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Contacts - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-light">Welcome, <?php echo escape($_SESSION['username']); ?></span>
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="users.php">Manage Users</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>All Contacts in System</h2>
        
        <div class="card mt-3">
            <div class="card-body">
                <form method="GET" action="" class="mb-3">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search by name, email, phone, or username..." value="<?php echo escape($search); ?>">
                        <button class="btn btn-primary" type="submit">Search</button>
                        <?php if($search): ?>
                            <a href="contacts.php" class="btn btn-secondary">Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Owner</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($contacts)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No contacts found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($contacts as $contact): ?>
                                    <tr>
                                        <td><?php echo $contact['id']; ?></td>
                                        <td><?php echo escape($contact['user_name']); ?></td>
                                        <td><?php echo escape($contact['name']); ?></td>
                                        <td><?php echo escape($contact['email']); ?></td>
                                        <td><?php echo escape($contact['phone']); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($contact['created_at'])); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="viewContact(<?php echo htmlspecialchars(json_encode($contact)); ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <a href="?delete=<?php echo $contact['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- View Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Contact Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Name:</strong> <span id="view_name"></span></p>
                    <p><strong>Email:</strong> <span id="view_email"></span></p>
                    <p><strong>Phone:</strong> <span id="view_phone"></span></p>
                    <p><strong>Address:</strong> <span id="view_address"></span></p>
                    <p><strong>Notes:</strong> <span id="view_notes"></span></p>
                    <p><strong>Owner:</strong> <span id="view_owner"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewContact(contact) {
            document.getElementById('view_name').textContent = contact.name || '-';
            document.getElementById('view_email').textContent = contact.email || '-';
            document.getElementById('view_phone').textContent = contact.phone || '-';
            document.getElementById('view_address').textContent = contact.address || '-';
            document.getElementById('view_notes').textContent = contact.notes || '-';
            document.getElementById('view_owner').textContent = contact.user_name || '-';
            new bootstrap.Modal(document.getElementById('viewModal')).show();
        }
    </script>
</body>
</html>