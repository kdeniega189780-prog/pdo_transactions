
<?php
function validate_positive($number) {
    return $number >= 0;
}
function compute_total($price, $qty) {
    return $price * $qty;
}
function redirect($page) {
    header("Location: $page");
    exit;
}
?>