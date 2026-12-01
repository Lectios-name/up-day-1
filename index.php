<?php
echo "1 пример<br>";
$name = "Анна";        // строка (string)
$age  = 17;             // целое число (integer)
$avg  = 4.5;            // дробное число (float)
$isStudent = true;     // логическое значение (boolean)

echo "Меня зовут " . $name . "<br>";
echo "Мне $age лет<br>";          // в двойных кавычках переменные подставляются
echo 'Средний балл: ' . $avg;   // в одинарных — НЕ подставляются

echo "<br><br>2 пример<br>";
$price = 250;      // цена одного тетрадного блока, руб.
$count = 7;        // количество

$total     = $price * $count;        // итоговая сумма
$discount  = $total * 0.10;          // скидка 10%
$toPay     = $total - $discount;    // к оплате

echo "Сумма: $total руб.<br>";
echo "Скидка: $discount руб.<br>";
echo "К оплате: $toPay руб.<br>";
echo "Остаток от деления 7 на 3: " . (7 % 3);


echo "<br><br>3 пример<br>";
$points = 78;   // баллы студента за тест

if ($points >= 90) {
    $grade = "5 (отлично)";
} elseif ($points >= 75) {
    $grade = "4 (хорошо)";
} elseif ($points >= 50) {
    $grade = "3 (удовлетворительно)";
} else {
    $grade = "2 (неудовлетворительно)";
}

echo "Баллы: $points. Оценка: $grade";

echo "<br><br>4 пример<br>";
$n = 7;
for ($i = 1; $i <= 10; $i++) {
    $res = $n * $i;
    echo "$n × $i = $res<br>";
}

echo "<br>5 пример<br>";
$sum = 0;
$i = 1;
while ($i <= 100) {
    $sum += $i;   // то же, что $sum = $sum + $i;
    $i++;
}
echo "Сумма чисел от 1 до 100: $sum";   // 5050
?>