<?php
require_once 'includes/db.php';

$stmt = $conn->prepare("SELECT * FROM items");
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn App</title>
</head>
<body>
    <h1>Overzicht</h1>

    <?php if (count($items) > 0): ?>
        <ul>
            <?php foreach ($items as $item): ?>
                <li>
                    <?= htmlspecialchars($item['titel']) ?> - 
                    <?= htmlspecialchars($item['jaartal']) ?> - 
                    <?= htmlspecialchars($item['status']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Er zijn nog geen items toegevoegd.</p>
    <?php endif; ?>
</body>
</html>