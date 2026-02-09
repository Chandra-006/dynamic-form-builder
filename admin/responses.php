
<?php
// Include database connection
require_once "../config/db.php";
// Fetch all forms for dropdown
$forms = $pdo->query("SELECT * FROM forms ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
// Get selected form id from query string
$form_id = isset($_GET['form_id']) ? (int)$_GET['form_id'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Form Responses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">View Form Responses</h2>
    </div>
        <!-- Form to select which form's responses to view -->
        <form method="get" class="row g-3 align-items-end mb-4">
            <div class="col-md-6">
                <label class="form-label">Select Form</label>
                <select name="form_id" class="form-select" required onchange="this.form.submit()">
                    <option value="">-- Select --</option>
                    <?php foreach ($forms as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= $form_id == $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['form_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

    <?php if ($form_id): ?>
        <?php if ($form_id && $fields): ?>
            <!-- Export and responses table for selected form -->
            <div class="mb-3">
                <a href="export_responses.php?form_id=<?= $form_id ?>" class="btn btn-outline-success btn-sm">Export CSV</a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <?php foreach ($fields as $f): ?>
                                <th><?= htmlspecialchars($f['label']) ?></th>
                            <?php endforeach; ?>
                            <th>Submitted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all responses for this form
                        $stmt = $pdo->prepare("SELECT * FROM form_responses WHERE form_id = ? ORDER BY submitted_at DESC");
                        $stmt->execute([$form_id]);
                        $responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($responses as $i => $resp):
                            // Fetch all field values for this response
                            $valsStmt = $pdo->prepare("SELECT field_id, value FROM form_response_values WHERE response_id = ?");
                            $valsStmt->execute([$resp['id']]);
                            $vals = $valsStmt->fetchAll(PDO::FETCH_KEY_PAIR);
                        ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <?php foreach ($fields as $f): ?>
                                <td><?= isset($vals[$f['id']]) ? htmlspecialchars($vals[$f['id']]) : '' ?></td>
                            <?php endforeach; ?>
                            <td><?= htmlspecialchars($resp['submitted_at']) ?></td>
                            <td><a href="view_response.php?id=<?= $resp['id'] ?>" class="btn btn-outline-primary btn-sm">View</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($form_id): ?>
            <div class="alert alert-info">No fields found for this form.</div>
        <?php endif; ?>
    <?php endif; ?>
    <a href="forms.php" class="btn btn-link mt-3">⬅ Back to Forms</a>
</div>
</body>
</html>
CREATE TABLE forms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_name VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE form_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_id INT NOT NULL,
    label VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    required TINYINT(1) NOT NULL DEFAULT 0,
    placeholder VARCHAR(255),
    sort_order INT NOT NULL DEFAULT 1,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE
);

CREATE TABLE field_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    field_id INT NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    FOREIGN KEY (field_id) REFERENCES form_fields(id) ON DELETE CASCADE
);

CREATE TABLE form_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_id INT NOT NULL,
    user_id INT NOT NULL,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE
);

CREATE TABLE form_response_values (
    id INT AUTO_INCREMENT PRIMARY KEY,
    response_id INT NOT NULL,
    field_id INT NOT NULL,
    value TEXT,
    FOREIGN KEY (response_id) REFERENCES form_responses(id) ON DELETE CASCADE,
    FOREIGN KEY (field_id) REFERENCES form_fields(id) ON DELETE CASCADE
);