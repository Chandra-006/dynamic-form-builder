
<?php
require_once "../config/db.php";

if (!isset($_GET['form_id'])) {
    die("Form not specified.");
}
$form_id = (int)$_GET['form_id'];

// Confirm form exists
$stmt = $pdo->prepare("SELECT * FROM forms WHERE id = ?");
$stmt->execute([$form_id]);
$form = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$form) die("Form not found.");

// Delete form and cascade (fields, options, responses, values)
$stmt = $pdo->prepare("DELETE FROM forms WHERE id = ?");
$stmt->execute([$form_id]);

header("Location: forms.php");
exit;
