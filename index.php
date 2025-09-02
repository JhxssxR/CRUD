<?php

require_once 'config.php';

$result = $conn->query("SELECT * FROM studentviolators");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Violators</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="center-container">
        <h1>Student Violators List</h1>
        <a href="create.php" class="btn">Add New Violator</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Sport</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['sport']) ?></td>
                <td><?= htmlspecialchars($row['age']) ?></td>
                <td>
                    <a href="update.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn" onclick="return confirm('Delete this record?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>