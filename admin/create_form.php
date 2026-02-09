

<?php
require_once "../config/db.php";


// If form_id is set, show add fields UI
if (isset($_GET['form_id'])) {
    $form_id = (int)$_GET['form_id'];
    // Fetch form name
    $stmt = $pdo->prepare("SELECT * FROM forms WHERE id = ?");
    $stmt->execute([$form_id]);
    $form = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$form) {
        die("Form not found.");
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Fields to <?= htmlspecialchars($form['form_name']) ?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
    <div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
        <h2 class="mb-4">Add Fields to: <?= htmlspecialchars($form['form_name']) ?></h2>
        <form method="post" action="save_field.php" class="mb-4">
            <input type="hidden" name="form_id" value="<?= $form_id ?>">
            <div class="mb-3">
                <label class="form-label">Field Label</label>
                <input type="text" name="label" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Field Type</label>
                <select name="type" id="field_type" class="form-select" required onchange="toggleOptions(this.value)">
                    <option value="text">Text</option>
                    <option value="textarea">Textarea</option>
                    <option value="number">Number</option>
                    <option value="date">Date</option>
                    <option value="dropdown">Dropdown</option>
                    <option value="checkbox">Checkbox</option>
                    <option value="radio">Radio</option>
                </select>
            </div>

                // If form_id is set, show add fields UI
                if (isset($_GET['form_id'])) {
                    $form_id = (int)$_GET['form_id'];
                    // Fetch form name
                    $stmt = $pdo->prepare("SELECT * FROM forms WHERE id = ?");
                    $stmt->execute([$form_id]);
                    $form = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$form) {
                        die("Form not found.");
                    }
                    ?>
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Add Fields to <?= htmlspecialchars($form['form_name']) ?></title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                        <link rel="stylesheet" href="../assets/style.css">
                    </head>
                    <body>
                    <div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
                        <h2 class="mb-4">Add Fields to: <?= htmlspecialchars($form['form_name']) ?></h2>
                        <form method="post" action="save_field.php" class="mb-4">
                            <input type="hidden" name="form_id" value="<?= $form_id ?>">
                            <div class="mb-3">
                                <label class="form-label">Field Label</label>
                                <input type="text" name="label" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Field Type</label>
                                <select name="type" id="field_type" class="form-select" required onchange="toggleOptions(this.value)">
                                    <option value="text">Text</option>
                                    <option value="textarea">Textarea</option>
                                    <option value="number">Number</option>
                                    <option value="date">Date</option>
                                    <option value="dropdown">Dropdown</option>
                                    <option value="checkbox">Checkbox</option>
                                    <option value="radio">Radio</option>
                                </select>
                            </div>
                            <div class="mb-3" id="options_box" style="display:none;">
                                <label class="form-label">Options (comma separated)</label>
                                <input type="text" name="options" class="form-control" placeholder="e.g. Option1,Option2,Option3">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Required</label>
                                <select name="required" class="form-select">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Placeholder (optional)</label>
                                <input type="text" name="placeholder" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" min="1" value="1" required>
                            </div>
                            <button type="submit" class="btn btn-success">Add Field</button>
                        </form>
                        <script>
                        function toggleOptions(type) {
                            var box = document.getElementById('options_box');
                            if (type === 'dropdown' || type === 'checkbox' || type === 'radio') {
                                box.style.display = '';
                            } else {
                                box.style.display = 'none';
                            }
                        }
                        </script>
                        <a href="forms.php" class="btn btn-link mb-3">⬅ Back to Forms</a>
                        <hr>
                        <h3>Current Fields</h3>
                        <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>Label</th><th>Type</th><th>Required</th><th>Placeholder</th><th>Sort Order</th><th>Options</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $fields = $pdo->prepare("SELECT * FROM form_fields WHERE form_id = ? ORDER BY sort_order");
                            $fields->execute([$form_id]);
                            foreach ($fields as $field) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($field['label']) . "</td>";
                                echo "<td>" . htmlspecialchars($field['type']) . "</td>";
                                echo "<td>" . ($field['required'] ? 'Yes' : 'No') . "</td>";
                                echo "<td>" . htmlspecialchars($field['placeholder']) . "</td>";
                                echo "<td>" . (int)$field['sort_order'] . "</td>";
                                // Show options if applicable
                                if (in_array($field['type'], ['dropdown','checkbox','radio'])) {
                                    $opts = $pdo->prepare("SELECT option_text FROM field_options WHERE field_id = ?");
                                    $opts->execute([$field['id']]);
                                    $optArr = $opts->fetchAll(PDO::FETCH_COLUMN);
                                    echo "<td>" . htmlspecialchars(implode(', ', $optArr)) . "</td>";
                                } else {
                                    echo "<td>-</td>";
                                }
                                echo "</tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    </body>
                    </html>
                    <?php
                    exit;
                }

                // Default: show create form UI
                ?>
            <div class="mb-3" id="options_box" style="display:none;">
                <label class="form-label">Options (comma separated)</label>
                <input type="text" name="options" class="form-control" placeholder="e.g. Option1,Option2,Option3">
            </div>
            <div class="mb-3">
                <label class="form-label">Required</label>
                <select name="required" class="form-select">
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Placeholder (optional)</label>
                <input type="text" name="placeholder" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" min="1" value="1" required>
            </div>
            <button type="submit" class="btn btn-success">Add Field</button>
        </form>
        <script>
        function toggleOptions(type) {
            var box = document.getElementById('options_box');
            if (type === 'dropdown' || type === 'checkbox' || type === 'radio') {
                box.style.display = '';
            } else {
                box.style.display = 'none';
            }
        }
        </script>
        <a href="forms.php" class="btn btn-link mb-3">⬅ Back to Forms</a>
        <hr>
        <h3>Current Fields</h3>
        <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th>Label</th><th>Type</th><th>Required</th><th>Placeholder</th><th>Sort Order</th><th>Options</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $fields = $pdo->prepare("SELECT * FROM form_fields WHERE form_id = ? ORDER BY sort_order");
            $fields->execute([$form_id]);
            foreach ($fields as $field) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($field['label']) . "</td>";
                echo "<td>" . htmlspecialchars($field['type']) . "</td>";
                echo "<td>" . ($field['required'] ? 'Yes' : 'No') . "</td>";
                echo "<td>" . htmlspecialchars($field['placeholder']) . "</td>";
                echo "<td>" . (int)$field['sort_order'] . "</td>";
                // Show options if applicable
                if (in_array($field['type'], ['dropdown','checkbox','radio'])) {
                    $opts = $pdo->prepare("SELECT option_text FROM field_options WHERE field_id = ?");
                    $opts->execute([$field['id']]);
                    $optArr = $opts->fetchAll(PDO::FETCH_COLUMN);
                    echo "<td>" . htmlspecialchars(implode(', ', $optArr)) . "</td>";
                } else {
                    echo "<td>-</td>";
                }
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>
        </div>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// Default: show create form UI
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
    <h2 class="mb-4">Create New Form</h2>
    <form method="post" action="save_form.php" class="mb-3">
        <div class="mb-3">
            <label class="form-label">Form Name</label>
            <input type="text" name="form_name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save Form</button>
    </form>
    <a href="forms.php" class="btn btn-link">⬅ Back to Forms</a>
</div>
</body>
</html>
