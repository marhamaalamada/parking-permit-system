<?php
require_once "config.php";

$stmt = $pdo->query("SELECT * FROM permits ORDER BY id DESC");
$permits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parking Permit System</title>
</head>
<body>

<h1>Parking Permit Information System</h1>

<a href="create.php">Add New Permit</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Permit Number</th>
        <th>Owner Name</th>
        <th>Vehicle Plate</th>
        <th>Vehicle Type</th>
        <th>Parking Area</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($permits as $permit): ?>
    <tr>
        <td><?= htmlspecialchars($permit['id']) ?></td>
        <td><?= htmlspecialchars($permit['permit_number']) ?></td>
        <td><?= htmlspecialchars($permit['owner_name']) ?></td>
        <td><?= htmlspecialchars($permit['vehicle_plate']) ?></td>
        <td><?= htmlspecialchars($permit['vehicle_type']) ?></td>
        <td><?= htmlspecialchars($permit['parking_area']) ?></td>
        <td><?= htmlspecialchars($permit['status']) ?></td>
        <td>
            <a href="view.php?id=<?= $permit['id'] ?>">View</a> |
            <a href="edit.php?id=<?= $permit['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $permit['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>