<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>
    <h1>Генератор таблицы умножения</h1>

    <form method="get">
        <label>Выберите число:
            <select name="n">
                <?php for ($i = 2; $i <= 9; $i++): ?>
                    <option value="<?= $i ?>"
                        <?php if (isset($_GET['n']) && (int)$_GET['n'] === $i) echo 'selected'; ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </label>
        <button type="submit">Показать</button>
    </form>

    <?php if (isset($_GET['n'])):
        $n = (int)$_GET['n'];
        if ($n >= 2 && $n <= 9): ?>
            <h2>Таблица умножения на <?= $n ?></h2>
            <table border="1" cellpadding="5" cellspacing="0">
                <?php for ($i = 1; $i <= 10; $i++):
                    $res = $n * $i;
                    $style = ($res % 2 == 0) ? 'background:#ffe9d2' : '';
                ?>
                    <tr style="<?= $style ?>">
                        <td><?= $n ?> × <?= $i ?></td>
                        <td><?= $res ?></td>
                    </tr>
                <?php endfor; ?>
            </table>
        <?php endif; ?>
    <?php else: ?>
        <p>Выберите число и нажмите "Показать"</p>
    <?php endif; ?>
</body>
</html>