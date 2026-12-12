<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 * Task 2: Demo code for the Person <- Professor class diagram
 */

require_once __DIR__ . "/lib/Professor.php";

$person = new Person("Ali");
$professor = new Professor("Khalid", 25000.50);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 2: Person and Professor</title>
</head>
<body>
    <h1>Person</h1>
    <?php
    $person->speak();
    echo "<p>getName(): " . htmlspecialchars($person->getName()) . "</p>";
    ?>

    <h1>Professor (extends Person)</h1>
    <?php
    $professor->speak();   // inherited from Person
    echo "<p>getName(): " . htmlspecialchars($professor->getName()) . "</p>";   // inherited
    $professor->Teach();   // defined in Professor
    ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
