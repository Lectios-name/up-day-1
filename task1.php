<?php
$login = "ponomarev";

$prefix = mb_strtoupper(mb_substr($login, 0, 3)); 

$number = rand(100, 999);

$symbols = ["!", "#", "$", "%"];
$randomSymbol = $symbols[rand(0, count($symbols) - 1)];

$password = $prefix . $number . $randomSymbol;

echo "<h2>Генератор паролей</h2>";
echo "<p>Сгенерированный пароль: <b>$password</b></p>";
echo "<p>Длина пароля: " . mb_strlen($password) . " символов</p>";

if (mb_strlen($password) < 8) {
    $needToAdd = 8 - mb_strlen($password);
    $password = $password . str_repeat("!", $needToAdd);
    echo "<p>Пароль дополнен до 8 символов: <b>$password</b></p>";
}

$visible = mb_substr($password, 0, 2);
$hiddenLength = mb_strlen($password) - 2;
$maskedPassword = $visible . str_repeat("*", $hiddenLength);

echo "<p>Замаскированный пароль: <b>$maskedPassword</b></p>";
?>