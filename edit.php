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

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $permit_number = trim($_POST['permit_number']);
    $owner_name = trim($_POST['owner_name']);
    $vehicle_plate = trim($_POST['vehicle_plate']);
    $vehicle_type = trim($_POST['vehicle_type']);
    $parking_area = trim($_POST['parking_area']);
    $status = $_POST['status'];

    if (
        empty($permit_number) ||
        empty($owner_name) ||
        empty($vehicle_plate) ||
        empty($vehicle_type) ||
        empty($parking_area)
    ) {
        $error = "All fields are required.";
    } elseif (!in_array($status, ['Active', 'Expired'], true)) {
        $error = "Invalid status.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE permits SET
            permit_number = ?,
            owner_name = ?,
            vehicle_plate = ?,
            vehicle_type = ?,
            parking_area = ?,
            status = ?
            WHERE id = ?"
        );

        $stmt->execute([
            $permit_number,
            $owner_name,
            $vehicle_plate,
            $vehicle_type,
            $parking_area,
            $status,
            $id
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Parking Permit</title>
</head>
<body>

<h1>Edit Parking Permit</h1>

<p style="color:red;"><?= htmlspecialchars($error) ?></p>

<form method="POST">

    Permit Number:<br>
    <input type="text" name="permit_number"
    value="<?= htmlspecialchars($permit['permit_number']) ?>" required><br><br>

    Owner Name:<br>
    <input type="text" name="owner_name"
    value="<?= htmlspecialchars($permit['owner_name']) ?>" required><br><br>

    Vehicle Plate:<br>
    <input type="text" name="vehicle_plate"
    value="<?= htmlspecialchars($permit['vehicle_plate']) ?>" required><br><br>

    Vehicle Type:<br>
    <select name="vehicle_type" required>
        <?php foreach (['Car', 'Motorcycle', 'Van', 'Truck'] as $type): ?>
            <option value="<?= $type ?>"
                <?= $permit['vehicle_type'] === $type ? 'selected' : '' ?>>
                <?= $type ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    Parking Area:<br>
    <input type="text" name="parking_area"
    value="<?= htmlspecialchars($permit['parking_area']) ?>" required><br><br>

    Status:<br>
    <select name="status" required>
        <option value="Active"
            <?= $permit['status'] === 'Active' ? 'selected' : '' ?>>
            Active
        </option>

        <option value="Expired"
            <?= $permit['status'] === 'Expired' ? 'selected' : '' ?>>
            Expired
        </option>
    </select><br><br>

    <button type="submit">Update Permit</button>

</form>

<br>
<a href="index.php">Back to Home</a>

</body>
</html>