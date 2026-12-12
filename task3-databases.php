<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 * Task 3: Connect to MariaDB and retrieve all database names
 */

require_once __DIR__ . "/models/database.php";

$databases = array();
$error = "";

try {
    $conn = db_connection();
    $databases = select_all_databases($conn);
    $conn = null; // close the connection
} catch (PDOException $e) {
    $error = "Connection failed: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 3: Show databases</title>
</head>
<body>
    <h1>Databases</h1>
    <?php if ($error != "") { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } else { ?>
        <p>Connected successfully</p>
        <ul>
            <?php foreach ($databases as $database) { ?>
                <li><?php echo htmlspecialchars($database); ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
