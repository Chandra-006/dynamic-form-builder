
<?php
require_once "../config/db.php";

if (!isset($_GET['form_id'])) {
    die("Form not specified.");
}
$form_id = (int)$_GET['form_id'];

// Fetch form
$stmt = $pdo->prepare("SELECT * FROM forms WHERE id = ?");
$stmt->execute([$form_id]);
$form = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$form) die("Form not found.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_name = trim($_POST['form_name']);
    if ($form_name === '') {
        $error = "Form name is required.";
    } else {
        $stmt = $pdo->prepare("UPDATE forms SET form_name = ? WHERE id = ?");
        $stmt->execute([$form_name, $form_id]);
        header("Location: forms.php");
        exit;
    }
}
?>
<h2>Edit Form</h2>
<form method="post">
    <label>Form Name</label><br>
    <input type="text" name="form_name" value="<?= htmlspecialchars($form['form_name']) ?>" required><br><br>
    <button type="submit">Save Changes</button>
</form>
<?php if (!empty($error)) echo '<div style="color:red">' . htmlspecialchars($error) . '</div>'; ?>
<a href="forms.php">⬅ Back to Forms</a>
