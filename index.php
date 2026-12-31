<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?, ?, ?)');
    $stmt->execute([$_POST['festival_name'], $_POST['days'], $_POST['city_id']]);
    header('Location: index.php');
    exit;
}

$festivals = $pdo->query('SELECT * FROM exam_festivals')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Festivals</h1>

    <form method="post" action="index.php">
        Festival name: <input type="text" name="festival_name" placeholder="festival_name" required><br>
        Days: <input type="number" name="days" placeholder="days" min="1" required><br>
        City ID: <input type="number" name="city_id" placeholder="city_id" min="1" required><br>
        <button type="submit">Add</button>
    </form>

    <table class="Table">
        <tr>
            <th>Festival Name</th>
            <th>Days</th>
            <th>City ID</th>
        </tr>
        <?php foreach ($festivals as $festival): ?>
            <tr>
                <td><?= htmlspecialchars($festival['festival_name'] ?? '') ?></td>
                <td><?= htmlspecialchars($festival['days'] ?? '') ?></td>
                <td><?= htmlspecialchars($festival['city_id'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>