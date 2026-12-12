<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 * Task 1: Power function with two parameters
 */

require_once __DIR__ . "/lib/power.php";

$base = $_GET["base"] ?? "2";
$exponent = $_GET["exponent"] ?? "10";
$error = "";

// Server-side validation
$valid_base = filter_var($base, FILTER_VALIDATE_FLOAT);
$valid_exponent = filter_var($exponent, FILTER_VALIDATE_INT, array(
    "options" => array("min_range" => -1000, "max_range" => 1000)
));

if ($valid_base === false) {
    $error = "Base must be a number.";
} elseif ($valid_exponent === false) {
    $error = "Exponent must be a whole number between -1000 and 1000.";
} elseif ($valid_base == 0 && $valid_exponent < 0) {
    $error = "Zero cannot be raised to a negative exponent.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1: Power function</title>
</head>
<body>
    <h1>Power function</h1>
    <form action="task1-power.php" method="get">
        <label for="base">Base:</label>
        <input type="number" step="any" id="base" name="base" required
               value="<?php echo htmlspecialchars($base); ?>">
        <label for="exponent">Exponent:</label>
        <input type="number" min="-1000" max="1000" id="exponent" name="exponent" required
               value="<?php echo htmlspecialchars($exponent); ?>">
        <input type="submit" value="Calculate">
    </form>

    <?php if ($error != "") { ?>
        <p><?php echo $error; ?></p>
    <?php } else { ?>
        <p>Recursive: <?php echo power($valid_base, $valid_exponent); ?></p>
        <p>Iterative: <?php echo power_iterative($valid_base, $valid_exponent); ?></p>
    <?php } ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
