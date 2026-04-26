<?php
$arr = [1, 1, 2, 2, 3, 4, 5, 5];

$result = array_unique($arr); 
$result = array_values($result);  
print_r($result);
?>