<?php
require_once "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid permit ID.");
}

$stmt = $pdo->prepare("SELECT * FROM permits WHERE id = ?");
$stmt->execute([$id]);
$permit = $stmt->fetch();

if (!$permit) {
    die("Permit not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Parking Permit</title>
</head>
<body>

<h1>Parking Permit Details</h1>

<p><strong>Permit Number:</strong>
<?= htmlspecialchars($permit['permit_number']) ?></p>

<p><strong>Owner Name:</strong>
<?= htmlspecialchars($permit['owner_name']) ?></p>

<p><strong>Vehicle Plate:</strong>
<?= htmlspecialchars($permit['vehicle_plate']) ?></p>

<p><strong>Vehicle Type:</strong>
<?= htmlspecialchars($permit['vehicle_type']) ?></p>

<p><strong>Parking Area:</strong>
<?= htmlspecialchars($permit['parking_area']) ?></p>

<p><strong>Status:</strong>
<?= htmlspecialchars($permit['status']) ?></p>

<a href="index.php">Back to Home</a>

</body>
</html>