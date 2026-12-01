<?php

function formatPrice($p) {
    return $p . " руб.";
}

$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$items = explode(",", $data);

$names = [];
$prices = [];

foreach ($items as $item) {
    $parts = explode(":", trim($item));
    $names[] = trim($parts[0]);
    $prices[] = (int)$parts[1]; 
}

echo "<h2>Анализ списка покупок</h2>";

echo "<h3>Позиции:</h3>";
echo "<ul>";
foreach ($names as $index => $name) {
    echo "<li>$name - " . formatPrice($prices[$index]) . "</li>";
}
echo "</ul>";

$total = array_sum($prices);
$expensive = max($prices);
$cheap = min($prices);
$average = round($total / count($prices));

echo "<h3>Статистика:</h3>";
echo "<p>Общая сумма: <b>" . formatPrice($total) . "</b></p>";
echo "<p>Самый дорогой товар: <b>" . formatPrice($expensive) . "</b></p>";
echo "<p>Самый дешёвый товар: <b>" . formatPrice($cheap) . "</b></p>";
echo "<p>Средняя цена: <b>" . formatPrice($average) . "</b></p>";

sort($names);
$list = implode(", ", $names);
echo "<p>Все товары по алфавиту: <b>$list</b></p>";
?>