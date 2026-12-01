<?php
echo "1 пример<br>";
$name = "  иВАН пЕТРОВ  ";

$name = trim($name);                       // убрали пробелы: "иВАН пЕТРОВ"
$name = mb_strtolower($name);             // "иван петров"
$name = mb_convert_case($name, MB_CASE_TITLE); // "Иван Петров"

echo "Имя: $name<br>";
echo "Длина имени: " . mb_strlen($name) . " символов<br>";
echo "Инициалы: " . mb_substr($name, 0, 1) . ".";

echo "<br><br>2 пример<br>";
$review = "Товар ужасный, доставка ужасная!";
$clean = str_replace("ужасн", "отличн", $review);
echo $clean . "<br>";   // "Товар отличный, доставка отличная!"

$card = "4276123456789012";
$masked = str_repeat("*", 12) . mb_substr($card, -4);
echo $masked;   // ************9012

echo "<br><br>3 пример<br>";
$marks = [5, 4, 3, 5, 2, 4, 5, 3, 4];

$count = count($marks);
$avg   = array_sum($marks) / $count;

echo "Оценок: $count<br>";
echo "Средний балл: " . round($avg, 2) . "<br>";
echo "Лучшая: " . max($marks) . ", худшая: " . min($marks) . "<br>";

if (in_array(2, $marks)) {
    echo "В классе есть двойки!<br>";
}

rsort($marks);
echo "По убыванию: " . implode(", ", $marks);

echo "<br><br>4 пример<br>";
$input = "яблоко,груша,банан,апельсин";

$fruits = explode(",", $input);   // разрезали строку в массив
echo "Фруктов: " . count($fruits) . "<br>";

$fruits[] = "киви";              // добавили элемент
sort($fruits);                    // отсортировали по алфавиту

$list = implode(" | ", $fruits);
echo $list;   // апельсин | банан | груша | киви | яблоко

echo "<br><br>5 пример<br>";
$dice = rand(1, 6);                    // случайное число от 1 до 6
echo "На кубике выпало: $dice<br>";

$price = 199.99;
echo "Округление: " . round($price) . "<br>";      // 200
echo "Вверх: " . ceil($price) . ", вниз: " . floor($price) . "<br>";

echo "Сегодня: " . date("d.m.Y") . "<br>";
echo "Время: " . date("H:i") . "<br>";

// Собственная функция: объявляем один раз — вызываем много раз
function square($x) {
    return $x * $x;
}
echo "Квадрат 9: " . square(9);
