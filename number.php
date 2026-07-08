<?php
$number = 2;

echo "--- แสดงเลขคู่ตั้งแต่ 2 ถึง 20 ---\n";

do {
    if ($number % 2 == 0) {
        echo $number . " ";
    }
    $number++;
} while ($number <= 20);

echo "\n";
?>