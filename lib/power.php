<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 */

// Recursive version: base^exponent = base * base^(exponent - 1)
function power($base, $exponent)
{
    if ($exponent == 0) {
        return 1;
    }
    if ($exponent < 0) {
        return 1 / power($base, -$exponent);
    }
    return $base * power($base, $exponent - 1);
}

// Iterative version of the same function
function power_iterative($base, $exponent)
{
    $result = 1;
    for ($i = 0; $i < abs($exponent); $i++) {
        $result *= $base;
    }
    return $exponent < 0 ? 1 / $result : $result;
}
