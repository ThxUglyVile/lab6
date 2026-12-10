<?php
date_default_timezone_set('Europe/Kyiv');
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $q1 = htmlspecialchars($_POST['q1'] ?? '');
    $q2 = htmlspecialchars($_POST['q2'] ?? '');
    $q3 = htmlspecialchars(trim($_POST['q3'] ?? ''));

    $displayTime = date("d.m.Y H:i:s");
    $fileTime = date("Y-m-d_H-i-s");

    if (!is_dir('survey')) {
        mkdir('survey', 0777, true);
    }

    $content = "Дата та час: $displayTime\n";
    $content .= "Ім'я: $name\n";
    $content .= "Email: $email\n";
    $content .= "1. Улюблений жанр ігор: $q1\n";
    $content .= "2. Платформа: $q2\n";
    $content .= "3. Улюблена гра або виконавець: $q3\n";

    file_put_contents("survey/{$fileTime}.txt", $content);
    $message = "Анкету успішно надіслано! Дата та час заповнення: $displayTime";
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета опитування — ЛР №6</title>
    <style>
        body { font-family: Arial, sans-serif; background: #121212; color: #f0f0f0; display: flex; justify-content: center; padding: 40px; }
        .card { background: #1e1e1e; padding: 25px 30px; border-radius: 10px; width: 420px; border: 1px solid #333; }
        h2 { margin-top: 0; color: #bb86fc; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input[type="text"], input[type="email"], select { width: 100%; padding: 8px; margin-top: 5px; border-radius: 5px; border: 1px solid #444; background: #2c2c2c; color: #fff; box-sizing: border-box; }
        .radio-group { margin-top: 5px; }
        .radio-group label { font-weight: normal; display: inline-block; margin-right: 15px; margin-top: 5px; }
        button { margin-top: 20px; width: 100%; padding: 10px; background: #bb86fc; color: #000; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        button:hover { background: #9965f4; }
        .success { background: #1b4332; color: #95d5b2; padding: 12px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #2d6a4f; }
    </style>
</head>
<body>
<div class="card">
    <h2>Опитування: Ігри та музика</h2>

    <?php if ($message): ?>
        <div class="success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Ваше ім'я:</label>
        <input type="text" name="name" required placeholder="Введіть ім'я">

        <label>Ваш Email:</label>
        <input type="email" name="email" required placeholder="example@gmail.com">

        <label>1. Який жанр ігор вам подобається найбільше?</label>
        <select name="q1">
            <option value="Екшн / Шутери">Екшн / Шутери</option>
            <option value="RPG / Відкритий світ">RPG / Відкритий світ</option>
            <option value="Симулятори / Гонки">Симулятори / Гонки</option>
            <option value="Інді">Інді</option>
        </select>

        <label>2. На чому ви найчастіше граєте?</label>
        <div class="radio-group">
            <label><input type="radio" name="q2" value="ПК / Ноутбук" checked> ПК / Ноутбук</label>
            <label><input type="radio" name="q2" value="Консоль"> Консоль</label>
            <label><input type="radio" name="q2" value="Телефон"> Телефон</label>
        </div>

        <label>3. Назвіть вашу улюблену гру або трек:</label>
        <input type="text" name="q3" required placeholder="Наприклад: GTA 5">

        <button type="submit">Надіслати відповідь</button>
    </form>
</div>
</body>
</html>