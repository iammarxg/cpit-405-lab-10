<?php
// Name: Ammar Alghamdi
// Student ID: 2335805
// Lab 10 - Part 1: Power function

// Recursive
function powerRecursive($base, $exponent)
{
    if ($exponent == 0) {
        return 1;
    }
    return $base * powerRecursive($base, $exponent - 1);
}

// Iterative
function powerIterative($base, $exponent)
{
    $result = 1;
    for ($i = 0; $i < $exponent; $i++) {
        $result *= $base;
    }
    return $result;
}

echo "2 ^ 10 (recursive) = " . powerRecursive(2, 10) . "<br>";
echo "3 ^ 4 (iterative) = " . powerIterative(3, 4) . "<br>";
?>
