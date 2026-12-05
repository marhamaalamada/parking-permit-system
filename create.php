<?php
require_once "config.php";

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
            "INSERT INTO permits
            (permit_number, owner_name, vehicle_plate, vehicle_type, parking_area, status)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $permit_number,
            $owner_name,
            $vehicle_plate,
            $vehicle_type,
            $parking_area,
            $status
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Parking Permit</title>
</head>
<body>

<h1>Add New Parking Permit</h1>

<p style="color:red;"><?= htmlspecialchars($error) ?></p>

<form method="POST">

    Permit Number:<br>
    <input type="text" name="permit_number" required><br><br>

    Owner Name:<br>
    <input type="text" name="owner_name" required><br><br>

    Vehicle Plate:<br>
    <input type="text" name="vehicle_plate" required><br><br>

    Vehicle Type:<br>
    <select name="vehicle_type" required>
        <option value="">Select Vehicle</option>
        <option value="Car">Car</option>
        <option value="Motorcycle">Motorcycle</option>
        <option value="Van">Van</option>
        <option value="Truck">Truck</option>
    </select><br><br>

    Parking Area:<br>
    <input type="text" name="parking_area" required><br><br>

    Status:<br>
    <select name="status" required>
        <option value="Active">Active</option>
        <option value="Expired">Expired</option>
    </select><br><br>

    <button type="submit">Save Permit</button>

</form>

<br>
<a href="index.php">Back to Home</a>

</body>
</html>