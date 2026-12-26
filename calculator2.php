<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
function calculator($a, $b, $operation) {
    if ($operation == '+') return $a + $b;
    if ($operation == '-') return $a - $b;
    if ($operation == '*') return $a * $b;
    if ($operation == '/') return $b == 0 ? 'Ошибка: деление на ноль' : $a / $b;
    if ($operation == '') return $a  $b;
    return 'Ошибка: неизвестная операция';
}

$result = '';

if (isset($_POST['a'])) {
    $a = $_POST['a'] ?? '';
    $b = $_POST['b'] ?? '';
    $operation = $_POST['operation'] ?? '';

    if (trim($a) == '' || trim($b) == '') {
        $result = 'Заполните оба числа';
    } elseif (!is_numeric($a) || !is_numeric($b)) {
        $result = 'Введите числа';
    } else {
        $result = calculator($a, $b, $operation);
    }
}

require 'calculator_form.php';
?>
    
</body>
</html>