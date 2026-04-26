<?php
function sumDigits($num) {
    $sum = 0;
    
    while ($num > 0) {
        $sum += $num % 10;
        $num = (int)($num / 10);
    }
    
    return $sum;
}

echo sumDigits(12345); 
?>