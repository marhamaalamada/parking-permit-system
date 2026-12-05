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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['confirm'])) {
        $stmt = $pdo->prepare("DELETE FROM permits WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Parking Permit</title>
</head>
<body>

<h1>Delete Parking Permit</h1>

<p>Are you sure you want to delete this permit?</p>

<p>
    <strong>Permit Number:</strong>
    <?= htmlspecialchars($permit['permit_number']) ?>
</p>

<p>
    <strong>Owner Name:</strong>
    <?= htmlspecialchars($permit['owner_name']) ?>
</p>

<form method="POST">
    <button type="submit" name="confirm" value="1">
        Yes, Delete
    </button>

    <a href="index.php">Cancel</a>
</form>

</body>
</html>