
<?php
// Include database connection
require_once "../config/db.php";
// Ensure response_id is provided
if (!isset($_GET['response_id'])) {
    die("Response not specified.");
}
$response_id = (int)$_GET['response_id'];

// Fetch response details
$stmt = $pdo->prepare("SELECT * FROM form_responses WHERE id = ?");
$stmt->execute([$response_id]);
$response = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$response) die("Response not found.");

// Fetch all fields for the form
$stmt = $pdo->prepare("SELECT * FROM form_fields WHERE form_id = ? ORDER BY sort_order");
$stmt->execute([$response['form_id']]);
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all field values for this response
$stmt = $pdo->prepare("SELECT * FROM form_response_values WHERE response_id = ?");
$stmt->execute([$response_id]);
$values = [];
foreach ($stmt as $row) {
    $values[$row['field_id']] = $row['value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Submission Details</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-white rounded shadow">
	<h2 class="mb-4">Submission Details</h2>
	<!-- Show user id and submission time -->
	<div class="mb-3"><b>User ID:</b> <?= $response['user_id'] ?></div>
	<div class="mb-4"><b>Submitted At:</b> <?= $response['submitted_at'] ?></div>
	<!-- Table showing all field values for this response -->
	<div class="table-responsive">
	<table class="table table-bordered table-hover align-middle">
		<thead class="table-light">
		<tr><th>Field Name</th><th>Value</th></tr>
		</thead>
		<tbody>
		<?php foreach ($fields as $field): ?>
			<tr>
				<td><?= htmlspecialchars($field['label']) ?></td>
				<td><?= htmlspecialchars(isset($values[$field['id']]) ? $values[$field['id']] : '') ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	</div>
	<a href="responses.php?form_id=<?= $response['form_id'] ?>" class="btn btn-link mt-3">⬅ Back to Submissions</a>
</div>
</body>
</html>
