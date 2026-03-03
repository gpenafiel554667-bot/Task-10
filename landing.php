<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
require 'join.php';

// CHECK IF EDIT MODE
$editUser = null;

if (isset($_GET['edit'])) {
  $users_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
  $stmt->execute([$users_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple PDO CRUD</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="card shadow-sm p-4">
    <h2 class="mb-3">Simple PDO CRUD</h2>
    <h5 class="text-secondary mb-3"><?= $editUser ? 'Update User' : 'Add User' ?></h5>

    <form method="POST">
        <?php if (!empty($editUser)): ?>
            <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" class="form-control" name="name"
                   value="<?= !empty($editUser) ? htmlspecialchars($editUser['name']) : '' ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" class="form-control" name="email"
                   value="<?= !empty($editUser) ? htmlspecialchars($editUser['email']) : '' ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Product:</label>
            <input type="text" class="form-control" name="product"
                   value="<?= !empty($editUser) ? htmlspecialchars($editUser['product'] ?? '') : '' ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Amount:</label>
            <input type="number" step="0.01" class="form-control" name="amount"
                   value="<?= !empty($editUser) ? htmlspecialchars($editUser['amount'] ?? '') : '' ?>" required>
        </div>

        <?php if (!empty($editUser)): ?>
            <button type="submit" name="update" class="btn btn-primary w-100 mb-2">Update</button>
            <a href="landing.php" class="btn btn-secondary w-100">Cancel</a>
        <?php else: ?>
            <button type="submit" name="add" class="btn btn-primary w-100">Add</button>
        <?php endif; ?>
    </form>
</div>
        </div>

        <!-- Table side -->
        <div class="col-lg-8">
            <div class="card shadow-sm p-3">
                <h5 class="text-secondary mb-3">User List</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['users_id']) ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['product']) ?></td>
                                <td><?= htmlspecialchars($user['amount']) ?></td>
                                <td>
                                    <a href="?edit=<?= $user['users_id'] ?>" class="btn btn-sm btn-info me-1">Edit</a>
                                    <a href="?delete=<?= $user['users_id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>