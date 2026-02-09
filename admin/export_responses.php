
<?php
// Include database connection
require_once "../config/db.php";
// Ensure form_id is provided
if (!isset($_GET['form_id'])) die("Form not specified.");
$form_id = (int)$_GET['form_id'];

// Fetch all fields for the form (for CSV header)
$stmt = $pdo->prepare("SELECT * FROM form_fields WHERE form_id = ? ORDER BY sort_order");
$stmt->execute([$form_id]);
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all responses for the form
$stmt = $pdo->prepare("SELECT * FROM form_responses WHERE form_id = ? ORDER BY submitted_at DESC");
$stmt->execute([$form_id]);
$responses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="form_' . $form_id . '_responses.csv"');
$out = fopen('php://output', 'w');

// Prepare header row: Response ID, User ID, Submitted At, then field labels
$header = ['Response ID', 'User ID', 'Submitted At'];
foreach ($fields as $f) {
    $header[] = $f['label'];
}
fputcsv($out, $header);

// Output each response as a row
foreach ($responses as $resp) {
    $row = [$resp['id'], $resp['user_id'], $resp['submitted_at']];
    // Fetch all field values for this response
    $stmt2 = $pdo->prepare("SELECT field_id, value FROM form_response_values WHERE response_id = ?");
    $stmt2->execute([$resp['id']]);
    $vals = [];
    foreach ($stmt2 as $v) {
        $vals[$v['field_id']] = $v['value'];
    }
    foreach ($fields as $f) {
        $row[] = isset($vals[$f['id']]) ? $vals[$f['id']] : '';
    }
    fputcsv($out, $row);
}
fclose($out);
exit;
