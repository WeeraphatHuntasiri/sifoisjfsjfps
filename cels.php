<?php
$celsius = 0; 
$max_celsius = 10; 

echo "--- ตารางแปลงค่าองศา C เป็น F ---\n";

while ($celsius <= $max_celsius) {
    $fahrenheit = ($celsius * 1.8) + 32;
    echo "Celsius: $celsius °C  =>  Fahrenheit: $fahrenheit °F\n";
    $celsius++; 
}
?>