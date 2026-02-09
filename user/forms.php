<?php
// Include database connection
require_once "../config/db.php";
// Fetch all forms for user to select
$stmt = $pdo->query("SELECT * FROM forms ORDER BY created_at DESC");
$forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Forms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
    <h2 class="mb-4">Available Forms</h2>
    <ul class="list-group mb-4">
    <?php foreach ($forms as $form): ?>
        <!-- List each form as a clickable item -->
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <a href="form.php?form_id=<?= $form['id']; ?>" class="fw-bold">
                <?= htmlspecialchars($form['form_name']); ?>
            </a>
            <span class="badge bg-primary">Open</span>
        </li>
    <?php endforeach; ?>
    </ul>
    <a href="../index.php" class="btn btn-link">⬅ Back to Home</a>
</div>
</body>
</html>
