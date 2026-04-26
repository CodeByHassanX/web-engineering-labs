<?php
$student = [
    "name" => "Sahil",
    "age" => 20,
    "course" => "Software Engineering"
];

echo $student["name"] . "<br>";


foreach ($student as $key => $value) {
    echo $key . " : " . $value . "<br>";
}
?>