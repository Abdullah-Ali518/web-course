

<?php
// Define variables and logic at the top
$pageTitle = "Dashboard";
$userName = "Alex";
$isLoggedIn = true;

$tasks = [
    "Review code",
    "Update database",
    "Deploy app"
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Welcome Message -->
    <h1>
        Welcome back, <?= htmlspecialchars($userName) ?>!
    </h1>

    <!-- Login Status -->
    <?php if ($isLoggedIn): ?>
        <p>
            Status: <strong>Online</strong>
        </p>
    <?php else: ?>
        <p>
            Please log in to continue.
        </p>
    <?php endif; ?>

    <!-- Task List -->
    <h2>Your Tasks:</h2>

    <ul>
        <?php foreach ($tasks as $task): ?>
            <li>
                <?= htmlspecialchars($task) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- External JavaScript -->
    <script src="script.js"></script>

</body>
</html>
