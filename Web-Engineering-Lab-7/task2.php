
<?php
$string = "I am string to be tested";

$reversedString = strrev($string);

$wordCount = str_word_count($string);

$position = strpos($string, "be");

echo "Original String: " . $string . "<br>";
echo "Reversed String: " . $reversedString . "<br>";
echo "Number of Words: " . $wordCount . "<br>";
echo "Position of 'be': " . $position . "<br>";
?>