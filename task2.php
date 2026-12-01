<?php
echo "<h2>FizzBuzz от 1 до 30</h2>";

$fizzCount = 0; 

for ($i = 1; $i <= 30; $i++) {

    if ($i % 2 == 0) {
        $parity = "чётное";
    } else {
        $parity = "нечётное";
    }

    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "<p>$i → <b>FizzBuzz</b> ($parity)</p>";
    } 
    elseif ($i % 3 == 0) {
        echo "<p>$i → <b>Fizz</b> ($parity)</p>";
        $fizzCount++; 
    } 
    elseif ($i % 5 == 0) {
        echo "<p>$i → <b>Buzz</b> ($parity)</p>";
    } 
    else {
        echo "<p>$i → $i ($parity)</p>";
    }
}

echo "<hr>";
echo "<h3>Статистика:</h3>";
echo "<p>Слово <b>Fizz</b> было выведено <b>$fizzCount</b> раз.</p>";
