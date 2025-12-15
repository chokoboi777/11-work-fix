<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
</head>

<body>

    <h2>Калькулятор</h2>

    <?php

    $number1 = '';
    $number2 = '';
    $operation = '';
    $result = '';
    $error = '';


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $number1 = $_POST['number1'] ?? '';
        $number2 = $_POST['number2'] ?? '';
        $operation = $_POST['operation'] ?? '';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $number1 = $_GET['number1'] ?? '';
        $number2 = $_GET['number2'] ?? '';
        $operation = $_GET['operation'] ?? '';
    }


    if ($number1 !== '' && $number2 !== '' && $operation !== '') {
        if (!is_numeric($number1) || !is_numeric($number2)) {
            $error = 'Ошибка: введите корректные числа.';
        } else {
            switch ($operation) {
                case '+':
                    $result = $number1 + $number2;
                    break;
                case '-':
                    $result = $number1 - $number2;
                    break;
                case '*':
                    $result = $number1 * $number2;
                    break;
                case '/':
                    if ($number2 == 0) {
                        $error = 'Ошибка: деление на ноль.';
                    } else {
                        $result = $number1 / $number2;
                    }
                    break;
                default:
                    $error = 'Ошибка: неверная операция.';
            }
        }
    }
    ?>

    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($result !== ''): ?>
        <p>Результат: <?= htmlspecialchars($number1) ?> <?= htmlspecialchars($operation) ?> <?= htmlspecialchars($number2) ?> = <?= htmlspecialchars($result) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="number1">Число 1:</label>
        <input type="text" name="number1" id="number1" value="<?= htmlspecialchars($number1) ?>" required><br><br>

        <label for="number2">Число 2:</label>
        <input type="text" name="number2" id="number2" value="<?= htmlspecialchars($number2) ?>" required><br><br>

        <label for="operation">Операция:</label>
        <select name="operation" id="operation" required>
            <option value="" <?= $operation === '' ? 'selected' : '' ?>>Выберите операцию</option>
            <option value="+" <?= $operation === '+' ? 'selected' : '' ?>>+</option>
            <option value="-" <?= $operation === '-' ? 'selected' : '' ?>>-</option>
            <option value="*" <?= $operation === '*' ? 'selected' : '' ?>>*</option>
            <option value="/" <?= $operation === '/' ? 'selected' : '' ?>>/</option>
        </select><br><br>

        <button type="submit">Посчитать</button>
    </form>

</body>

</html>