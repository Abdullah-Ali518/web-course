<?php
// Define variables and logic at the top
$pageTitle = "Dashboard";
$userName = "Alex";
$isLoggedIn = true;
$tasks = ["Review code", "Update database", "Deploy app"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
</head>
<body>

    <!-- 1. Short echo tag (<?= ?>) for quick variable output -->
    <h1>Welcome back, <?= htmlspecialchars($userName) ?>!</h1>

    <!-- 2. Inline conditional (if/else) -->
    <?php if ($isLoggedIn): ?>
        <p>Status: <strong>Online</strong></p>
    <?php else: ?>
        <p>Please log in to continue.</p>
    <?php endif; ?>

    <!-- 3. Inline loop (foreach) -->
    <h2>Your Tasks:</h2>
    <ul>
        <?php foreach ($tasks as $task): ?>
            <li><?= htmlspecialchars($task) ?></li>
        <?php endforeach; ?>
    </ul>

</body>
</html>
