<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>
    <h1>Анкета абитуриента</h1>

    <?php
    $errors = [];
    $success = false;
    $name = '';
    $age = '';
    $language = '';
    $agree = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name     = trim($_POST['name'] ?? '');
        $age      = (int)($_POST['age'] ?? 0);
        $language = trim($_POST['language'] ?? '');
        $agree    = isset($_POST['agree']);

        if ($name === '') {
            $errors[] = 'Введите ФИО';
        }

        if ($age === 0) {
            $errors[] = 'Укажите возраст';
        } elseif ($age < 14) {
            $errors[] = 'Возраст должен быть не менее 14 лет';
        }

        if ($language === '') {
            $errors[] = 'Выберите любимый язык программирования';
        }

        if (!$agree) {
            $errors[] = 'Без согласия анкета не принимается';
        }

        if (empty($errors)) {
            $success = true;
        }
    }
    ?>

    <?php if (!empty($errors)): ?>
        <div style="color:red; border:1px solid red; padding:10px; margin:10px 0;">
            <b>Ошибки:</b>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="border:2px solid green; padding:15px; margin:10px 0; background:#e8f5e9;">
            <h2>Анкета принята!</h2>
            <p><b>Имя:</b> <?= htmlspecialchars($name) ?></p>
            <p><b>Возраст:</b> <?= htmlspecialchars($age) ?></p>
            <p><b>Любимый язык:</b> <?= htmlspecialchars($language) ?></p>
            <?php if ($language === 'PHP'): ?>
                <p><b>Отличный выбор!</b></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>ФИО:<br>
                <input type="text" name="name"
                       value="<?= htmlspecialchars($name) ?>"
                       required>
            </label>
        </p>
        <p>
            <label>Возраст:<br>
                <input type="number" name="age"
                       value="<?= htmlspecialchars($age) ?>"
                       min="1" required>
            </label>
        </p>
        <p>
            <label>Любимый язык программирования:<br>
                <select name="language">
                    <option value="">-- Выберите --</option>
                    <?php
                    $langs = ['PHP', 'Python', 'JavaScript', 'C++'];
                    foreach ($langs as $lang):
                        $selected = ($language === $lang) ? 'selected' : '';
                    ?>
                        <option value="<?= $lang ?>" <?= $selected ?>><?= $lang ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>
                <input type="checkbox" name="agree"
                       <?= $agree ? 'checked' : '' ?>>
                Согласен на обработку данных
            </label>
        </p>
        <p>
            <button type="submit">Отправить анкету</button>
        </p>
    </form>
</body>
</html>