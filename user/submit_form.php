<?php
// Include database connection
require_once "../config/db.php";

// Handle form submission only if POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_id = (int)$_POST['form_id'];
    $user_id = 1; // Dummy user id (no authentication per requirements)

    // Fetch all fields for this form for validation
    $stmt = $pdo->prepare("SELECT * FROM form_fields WHERE form_id = ?");
    $stmt->execute([$form_id]);
    $fields = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $errors = [];
    $values = [];
    foreach ($fields as $field) {
        $name = 'field_' . $field['id'];
        $value = isset($_POST[$name]) ? $_POST[$name] : null;
        // Check if required field is filled
        if ($field['required'] && ($value === null || $value === '' || (is_array($value) && count($value) == 0))) {
            $errors[] = $field['label'] . ' is required.';
        }
        // Validate options for dropdown, radio, checkbox
        if (in_array($field['type'], ['dropdown','radio','checkbox'])) {
            $optStmt = $pdo->prepare("SELECT option_text FROM field_options WHERE field_id = ?");
            $optStmt->execute([$field['id']]);
            $validOpts = $optStmt->fetchAll(PDO::FETCH_COLUMN);
            if ($field['type'] === 'checkbox') {
                if ($value) {
                    foreach ((array)$value as $v) {
                        if (!in_array($v, $validOpts)) {
                            $errors[] = $field['label'] . ' has invalid value.';
                        }
                    }
                }
            } else {
                if ($value && !in_array($value, $validOpts)) {
                    $errors[] = $field['label'] . ' has invalid value.';
                }
            }
        }
        $values[$field['id']] = $value;
    }

    // If there are validation errors, show them and stop
    if ($errors) {
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
        echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">';
        echo '<link rel="stylesheet" href="../assets/style.css">';
        echo '<title>Form Error</title></head><body><div class="container mt-5 mb-5 p-4 bg-white rounded shadow">';
        foreach ($errors as $err) echo '<div class="alert alert-danger">' . htmlspecialchars($err) . '</div>';
        echo '<a href="javascript:history.back()" class="btn btn-link">⬅ Go Back</a>';
        echo '</div></body></html>';
        exit;
    }

    // Insert the response into form_responses table
    $stmt = $pdo->prepare("INSERT INTO form_responses (form_id, user_id, submitted_at) VALUES (?, ?, NOW())");
    $stmt->execute([$form_id, $user_id]);
    $response_id = $pdo->lastInsertId();

    // Insert each field's value into form_response_values
    foreach ($values as $field_id => $value) {
        if (is_array($value)) {
            // Store multiple checkbox values as comma-separated string
            $value = implode(", ", $value);
        }
        $stmt = $pdo->prepare("INSERT INTO form_response_values (response_id, field_id, value) VALUES (?, ?, ?)");
        $stmt->execute([$response_id, $field_id, $value]);
    }

    // Show success message after submission
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="../assets/style.css">';
    echo '<title>Form Submitted</title></head><body><div class="container mt-5 mb-5 p-4 bg-white rounded shadow">';
    echo '<div class="alert alert-success"><h4 class="mb-0">Thank you! Your response has been recorded.</h4></div>';
    echo '<a href="forms.php" class="btn btn-link">⬅ Back to Forms</a>';
    echo '</div></body></html>';
    exit;
}
// If not POST, redirect to forms list
header("Location: forms.php");
exit;
