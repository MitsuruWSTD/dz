<?php
$name = "Артём";
$age = 14;
$city = "Пенза";

$total = $age + 6;

echo "<h1>Привет, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "!</h1>";
echo "<p>Город: " . htmlspecialchars($city, ENT_QUOTES, 'UTF-8') . "</p>";
echo "<p>Возраст: " . $age . "</p>";
echo "<p>Через 6 лет тебе будет: " . $total . "</p>";
?>
