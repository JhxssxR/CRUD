<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $violation = $_POST['violation'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("INSERT INTO studentviolators (name, violation, age) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $violation, $age);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student Violator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="center-container">
        <h1>Add Student Violator</h1>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required>
            <label for="violation">Violation:</label>
            <input type="text" name="violation" id="violation" required>
            <label for="age">Age:</label>
            <input type="number" name="age" id="age" required>
            <button type="submit" class="btn">Create</button>
        </form>
        <a href="index.php" class="btn">Back to List</a>
    </div>
</body>
</html>