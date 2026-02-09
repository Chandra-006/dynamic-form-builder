<?php
// Include database connection
require_once "../config/db.php";
// Ensure form_id is provided
if (!isset($_GET['form_id'])) {
    die("Form not specified.");
}
$form_id = (int)$_GET['form_id'];
// Fetch form details
$stmt = $pdo->prepare("SELECT * FROM forms WHERE id = ?");
$stmt->execute([$form_id]);
$form = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$form) die("Form not found.");
// Fetch all fields for this form
$stmt = $pdo->prepare("SELECT * FROM form_fields WHERE form_id = ? ORDER BY sort_order");
$stmt->execute([$form_id]);
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($form['form_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
    <h2 class="mb-4"><?= htmlspecialchars($form['form_name']) ?></h2>
    <form method="post" action="submit_form.php">
        <input type="hidden" name="form_id" value="<?= $form_id ?>">
        <?php foreach ($fields as $field): ?>
            <!-- Render each field dynamically based on its type -->
            <div class="mb-3">
                <label class="form-label fw-bold"><?= htmlspecialchars($field['label']) ?><?= $field['required'] ? ' *' : '' ?></label>
                <?php
                $name = 'field_' . $field['id'];
                $required = $field['required'] ? 'required' : '';
                $placeholder = $field['placeholder'] ? 'placeholder="' . htmlspecialchars($field['placeholder']) . '"' : '';
                // Fetch options if needed
                if (in_array($field['type'], ['dropdown','radio','checkbox'])) {
                    $optStmt = $pdo->prepare("SELECT * FROM field_options WHERE field_id = ?");
                    $optStmt->execute([$field['id']]);
                    $options = $optStmt->fetchAll(PDO::FETCH_ASSOC);
                }
                // Render the correct input type
                switch ($field['type']) {
                    case 'text':
                        echo "<input type='text' name='$name' class='form-control' $placeholder $required>";
                        break;
                    case 'textarea':
                        echo "<textarea name='$name' class='form-control' $placeholder $required></textarea>";
                        break;
                    case 'number':
                        echo "<input type='number' name='$name' class='form-control' $placeholder $required>";
                        break;
                    case 'date':
                        echo "<input type='date' name='$name' class='form-control' $placeholder $required>";
                        break;
                    case 'dropdown':
                        echo "<select name='$name' class='form-select' $required>";
                        echo "<option value=''>Select...</option>";
                        foreach ($options as $opt) {
                            $val = htmlspecialchars($opt['option_text']);
                            echo "<option value='$val'>$val</option>";
                        }
                        echo "</select>";
                        break;
                    case 'radio':
                        echo '<div>';
                        foreach ($options as $opt) {
                            $val = htmlspecialchars($opt['option_text']);
                            echo "<label class='me-3'><input type='radio' name='$name' value='$val' $required class='form-check-input'> $val</label> ";
                        }
                        echo '</div>';
                        break;
                    case 'checkbox':
                        echo '<div>';
                        foreach ($options as $opt) {
                            $val = htmlspecialchars($opt['option_text']);
                            echo "<label class='me-3'><input type='checkbox' name='{$name}[]' value='$val' class='form-check-input'> $val</label> ";
                        }
                        echo '</div>';
                        break;
                }
                ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>
    <a href="forms.php" class="btn btn-link mt-3">⬅ Back to Forms</a>
</div>
</body>
</html>
