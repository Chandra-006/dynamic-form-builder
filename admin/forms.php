
<?php
// Include database connection
require_once "../config/db.php";

// Fetch all forms from the database, newest first
$stmt = $pdo->query("SELECT * FROM forms ORDER BY created_at DESC");
$forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – Forms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Admin – Forms</h2>
        <a href="create_form.php" class="btn btn-primary">➕ Create New Form</a>
    </div>
    <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Form Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($forms as $form): ?>
            <tr>
                <!-- Display form ID -->
                <td><?= $form['id']; ?></td>
                <!-- Display form name, escaped for safety -->
                <td><?= htmlspecialchars($form['form_name']); ?></td>
                <td>
                    <!-- Action buttons: Add Fields, Edit, Delete -->
                    <a href="create_form.php?form_id=<?= $form['id']; ?>" class="btn btn-sm btn-info">Add Fields</a>
                    <a href="edit_form.php?form_id=<?= $form['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_form.php?form_id=<?= $form['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this form and all its data?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
