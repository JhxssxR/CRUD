<?php


require_once 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM studentviolators WHERE id = $id");
    $data = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $violation = $_POST['violation'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("UPDATE studentviolators SET name = ?, violation = ?, age = ? WHERE id = ?");
    $stmt->bind_param("ssii", $name, $violation, $age, $id);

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
    <title>Edit Student Violator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="center-container">
        <h1>Edit Student Violator</h1>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="id" value="<?= isset($data['id']) ? $data['id'] : '' ?>">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="<?= isset($data['name']) ? htmlspecialchars($data['name']) : '' ?>" required>
            <label for="violation">Violation:</label>
            <input type="text" name="violation" id="violation" value="<?= isset($data['violation']) ? htmlspecialchars($data['violation']) : '' ?>" required>
            <label for="age">Age:</label>
            <input type="number" name="age" id="age" value="<?= isset($data['age']) ? htmlspecialchars($data['age']) : '' ?>" required>
            <button type="submit" class="btn">Update</button>
        </form>
        <a href="index.php" class="btn">Back to List</a>
    </div>
</body>
</html>