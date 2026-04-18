<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (isAdmin()) {
    redirect('admin/dashboard.php');
}

$user_id = $_SESSION['user_id'];
$message = '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Handle contact deletion
if (isset($_GET['delete'])) {
    $contact_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");
    if ($stmt->execute([$contact_id, $user_id])) {
        $message = '<div class="alert alert-success">Contact deleted successfully!</div>';
    }
}

// Handle contact add/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contact_id = $_POST['contact_id'] ?? '';
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $notes = trim($_POST['notes']);
    
    if (empty($name)) {
        $message = '<div class="alert alert-danger">Name is required!</div>';
    } else {
        if ($contact_id) {
            // Update existing contact
            $stmt = $pdo->prepare("UPDATE contacts SET name=?, email=?, phone=?, address=?, notes=? WHERE id=? AND user_id=?");
            if ($stmt->execute([$name, $email, $phone, $address, $notes, $contact_id, $user_id])) {
                $message = '<div class="alert alert-success">Contact updated successfully!</div>';
            }
        } else {
            // Add new contact
            $stmt = $pdo->prepare("INSERT INTO contacts (user_id, name, email, phone, address, notes) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $name, $email, $phone, $address, $notes])) {
                $message = '<div class="alert alert-success">Contact added successfully!</div>';
            }
        }
    }
}

$contacts = getContacts($pdo, $user_id, $search);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Contact Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Contact Manager</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-light">Welcome, <?php echo escape($_SESSION['username']); ?></span>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php echo $message; ?>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Add New Contact</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone">
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Contact</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>My Contacts</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="" class="mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Search contacts..." value="<?php echo escape($search); ?>">
                                <button class="btn btn-primary" type="submit">Search</button>
                                <?php if($search): ?>
                                    <a href="dashboard.php" class="btn btn-secondary">Clear</a>
                                <?php endif; ?>
                            </div>
                        </form>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($contacts)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No contacts found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($contacts as $contact): ?>
                                            <tr>
                                                <td><?php echo escape($contact['name']); ?></td>
                                                <td><?php echo escape($contact['email']); ?></td>
                                                <td><?php echo escape($contact['phone']); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-info" onclick="editContact(<?php echo htmlspecialchars(json_encode($contact)); ?>)">
                                                        <i class="fas fa-edit"></i> Edit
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
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Contact</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="contact_id" id="edit_id">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="edit_phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit_phone" name="phone">
                        </div>
                        <div class="mb-3">
                            <label for="edit_address" class="form-label">Address</label>
                            <textarea class="form-control" id="edit_address" name="address" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="edit_notes" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Contact</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editContact(contact) {
            document.getElementById('edit_id').value = contact.id;
            document.getElementById('edit_name').value = contact.name;
            document.getElementById('edit_email').value = contact.email || '';
            document.getElementById('edit_phone').value = contact.phone || '';
            document.getElementById('edit_address').value = contact.address || '';
            document.getElementById('edit_notes').value = contact.notes || '';
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
</body>
</html>