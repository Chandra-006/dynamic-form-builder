
<?php
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $form_name = trim($_POST['form_name']);

    // Server-side validation
    if ($form_name === '') {
        die("Form name is required");
    }

    $stmt = $pdo->prepare("INSERT INTO forms (form_name) VALUES (?)");
    $stmt->execute([$form_name]);

    header("Location: forms.php");
    exit;
}
