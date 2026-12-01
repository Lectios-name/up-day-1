<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Визитка</title></head>
<body>
<?php
  $name  = "Иван Петров";
  $group = "ИС-21";
  $year  = date("Y");   // текущий год подставится сам
?>
<h1><?= $name ?></h1>
<p>Студент группы <b><?= $group ?></b></p>
<footer>© <?= $year ?></footer>


<h2>Мои любимые предметы</h2>
<ul>
<?php
  $subjects = ["Математика", "Информатика", "Физкультура","Русский  язык", "Физика"];
  foreach ($subjects as $s) {
      echo "<li>$s</li>";
  }
?>
</ul>

<form method="get">
  <input type="text" name="username" placeholder="Ваше имя">
  <button type="submit">Поздороваться</button>
</form>

<?php
if (isset($_GET['username']) && $_GET['username'] !== '') {
    $user = htmlspecialchars($_GET['username']);
    echo "<p>Здравствуйте, <b>$user</b>!</p>";
} else {
    echo "<p>Введите имя и нажмите кнопку.</p>";
}
?>


<form method="post">
  <input type="number" name="a" placeholder="Число 1" required>
  <input type="number" name="b" placeholder="Число 2" required>
  <button type="submit">Сложить</button>
</form>

<?php
if (isset($_POST['a'], $_POST['b'])) {
    $a = (float)$_POST['a'];   // приводим строку к числу
    $b = (float)$_POST['b'];
    $sum = $a + $b;
    echo "<p>Результат: $a + $b = <b>$sum</b></p>";
}
?>
</body></html>

