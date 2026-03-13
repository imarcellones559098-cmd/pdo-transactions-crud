<?php
// Validates that numbers are not negative
function validateNumber($value) {
    return (is_numeric($value) && $value >= 0);
}

// Calculates Price x Quantity
function calculateTotal($price, $qty) {
    return $price * $qty;
}

// Handles Page Redirection
function redirectTo($page) {
    header("Location: $page");
    exit();
}
?>
