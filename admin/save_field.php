
<?php
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_id = (int)$_POST['form_id'];
    $label = trim($_POST['label']);
    $type = $_POST['type'];
    $required = isset($_POST['required']) ? (int)$_POST['required'] : 0;
    $placeholder = isset($_POST['placeholder']) ? trim($_POST['placeholder']) : '';
    $sort_order = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 1;
    $options = isset($_POST['options']) ? trim($_POST['options']) : '';

    // Validate required fields
    if ($label === '' || $type === '' || !$form_id) {
        die("All required fields must be filled.");
    }

    // Insert into form_fields
    $stmt = $pdo->prepare("INSERT INTO form_fields (form_id, label, type, required, placeholder, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$form_id, $label, $type, $required, $placeholder, $sort_order]);
    $field_id = $pdo->lastInsertId();

    // If field type needs options, insert them
    if (in_array($type, ['dropdown', 'checkbox', 'radio']) && $options !== '') {
        $opts = array_map('trim', explode(',', $options));
        foreach ($opts as $opt) {
            if ($opt !== '') {
                $stmtOpt = $pdo->prepare("INSERT INTO field_options (field_id, option_text) VALUES (?, ?)");
                $stmtOpt->execute([$field_id, $opt]);
            }
        }
    }

    header("Location: create_form.php?form_id=" . $form_id);
    exit;
}
