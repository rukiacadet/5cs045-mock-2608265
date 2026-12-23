<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/connect.php';

if (!isset($pdo) && isset($conn) && $conn instanceof mysqli) {
    $mysqli = $conn;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $snackName = trim((string)($_POST['snackName'] ?? ''));
    $priceRaw  = $_POST['price'] ?? '';

    if ($snackName !== '' && is_numeric($priceRaw)) {
        $price = (float)$priceRaw;

        if (isset($pdo) && $pdo instanceof PDO) {
            $stmt = $pdo->prepare('INSERT INTO exam_snacks (snackName, price) VALUES (:snackName, :price)');
            $stmt->execute([
                ':snackName' => $snackName,
                ':price'     => $price,
            ]);
        } elseif (isset($mysqli) && $mysqli instanceof mysqli) {
            $stmt = $mysqli->prepare('INSERT INTO exam_snacks (snackName, price) VALUES (?, ?)');
            $stmt->bind_param('sd', $snackName, $price);
            $stmt->execute();
            $stmt->close();
        }
    }

    header('Location: index.php');
    exit;
}

$snacks = [];
if (isset($pdo) && $pdo instanceof PDO) {
    $stmt = $pdo->query('SELECT snackID, snackName, price FROM exam_snacks ORDER BY snackID DESC');
    $snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif (isset($mysqli) && $mysqli instanceof mysqli) {
    $result = $mysqli->query('SELECT snackID, snackName, price FROM exam_snacks ORDER BY snackID DESC');
    if ($result) {
        $snacks = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Snacks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exam Snacks</h1>

    <form method="post" action="index.php">
        <input type="text" name="snackName" placeholder="Snack name" required>
        <input type="number" name="price" step="0.01" min="0" placeholder="Price" required>
        <button type="submit">Add Snack</button>
    </form>

    <div class="cards">
        <?php foreach ($snacks as $row): ?>
            <div class="card">
                <div>Name : <?= htmlspecialchars((string)$row['snackName'], ENT_QUOTES, 'UTF-8') ?></div>
                <div>price : <?= htmlspecialchars(number_format((float)$row['price'], 2, '.', ''), ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>