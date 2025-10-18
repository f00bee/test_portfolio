<?php
// Массив с вопросами и правильными ответами
$questions = [
    1 => ['question' => 'Что делает функция strlen() в PHP?', 'answer' => 'a',
          'options' => ['a' => 'Возвращает длину строки', 'b' => 'Считает количество слов', 'c' => 'Обрезает строку', 'd' => 'Удаляет пробелы']],
    2 => ['question' => 'Как объявить массив в PHP?', 'answer' => 'c',
          'options' => ['a' => 'array = []', 'b' => 'new array()', 'c' => '$arr = array();', 'd' => 'let arr = []']],
    3 => ['question' => 'Какой тег используется для вставки PHP-кода?', 'answer' => 'b',
          'options' => ['a' => '<php>', 'b' => '<?php ?>', 'c' => '<script>', 'd' => '{php}']],
    4 => ['question' => 'Как соединить строки в PHP?', 'answer' => 'a',
          'options' => ['a' => '.', 'b' => '+', 'c' => '&', 'd' => ',']],
    5 => ['question' => 'Как проверить, существует ли файл?', 'answer' => 'd',
          'options' => ['a' => 'file_exist()', 'b' => 'isset_file()', 'c' => 'exists()', 'd' => 'file_exists()']],
    6 => ['question' => 'Что делает функция include?', 'answer' => 'a',
          'options' => ['a' => 'Вставляет и выполняет другой PHP-файл', 'b' => 'Импортирует библиотеку JS', 'c' => 'Вызывает API', 'd' => 'Создает переменную']],
    7 => ['question' => 'Какой тип данных возвращает функция is_array()?', 'answer' => 'b',
          'options' => ['a' => 'int', 'b' => 'bool', 'c' => 'string', 'd' => 'array']],
    8 => ['question' => 'Что делает оператор === ?', 'answer' => 'd',
          'options' => ['a' => 'Сравнивает значения', 'b' => 'Присваивает значение', 'c' => 'Проверяет тип', 'd' => 'Сравнивает по значению и типу']],
    9 => ['question' => 'Какой суперглобальный массив содержит данные формы (POST)?', 'answer' => 'a',
          'options' => ['a' => '$_POST', 'b' => '$_GET', 'c' => '$_REQUEST', 'd' => '$_FORM']],
    10 => ['question' => 'Как вывести текст на экран в PHP?', 'answer' => 'c',
          'options' => ['a' => 'print()', 'b' => 'write()', 'c' => 'echo', 'd' => 'log()']],
];

$score = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($questions as $num => $q) {
        if (isset($_POST["q$num"]) && $_POST["q$num"] === $q['answer']) {
            $score++;
        }
    }
    echo "<h2>Ваш результат: $score из " . count($questions) . "</h2>";
    echo "<a href='test.php'>Пройти снова</a>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP Тест из 10 вопросов</title>
</head>
<body>
    <h1>Тест по PHP</h1>
    <form method="post">
        <?php foreach ($questions as $num => $q): ?>
            <fieldset style="margin-bottom:20px;">
                <legend><b><?= $num ?>. <?= $q['question'] ?></b></legend>
                <?php foreach ($q['options'] as $key => $option): ?>
                    <label>
                        <input type="radio" name="q<?= $num ?>" value="<?= $key ?>"> <?= $option ?>
                    </label><br>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>
        <button type="submit">Отправить ответы</button>
    </form>
</body>
</html>
