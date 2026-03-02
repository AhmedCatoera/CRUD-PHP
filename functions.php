
<?php

function validate_number($value) {
    
    if (!is_numeric($value)) {
        return false;
    }
    $num = floatval($value);
    if ($num < 0) {
        return false;
    }
    return true;
}


function compute_total($price, $quantity) {
    if (!validate_number($price) || !validate_number($quantity)) {
        throw new InvalidArgumentException('Price and quantity must be non-negative numbers.');
    }
    return $price * $quantity;
}


function redirect_to($url) {
    header("Location: $url");
    exit;
}
?>