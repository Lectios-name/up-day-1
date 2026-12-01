<?php
$rub      = 15000;   
$usdRate  = 92.5;    
$eurRate  = 99.8;    
$commission = 0.02;  

$usdGross = $rub / $usdRate;
$eurGross = $rub / $eurRate;

$usd = $usdGross * (1 - $commission);  
$eur = $eurGross * (1 - $commission);

$usd = round($usd, 2);
$eur = round($eur, 2);


echo "<h2>Конвертер валют</h2>";
echo "<p>$rub руб. = <b>$usd долларов</b> (с учётом комиссии 2%)</p>";
echo "<p>$rub руб. = <b>$eur евро</b> (с учётом комиссии 2%)</p>";

if ($usd < 100) {
    echo "<p style='color:red;'>Сумма слишком мала для обмена</p>";
}
