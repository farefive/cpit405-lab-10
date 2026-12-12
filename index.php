<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 * CPIT-405 Lab 10: PHP and MariaDB
 */

$tasks = array(
    "task1-power.php"     => "Task 1: Power function",
    "task2-oop.php"       => "Task 2: Person and Professor classes",
    "task3-databases.php" => "Task 3: Show all databases"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 10: PHP and MariaDB</title>
</head>
<body>
    <h1>Lab 10: PHP and MariaDB</h1>
    <ul>
        <?php foreach ($tasks as $file => $title) { ?>
            <li><a href="<?php echo $file; ?>"><?php echo $title; ?></a></li>
        <?php } ?>
    </ul>
</body>
</html>
