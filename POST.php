<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body><?php
$name = trim($_GET['name'] ?? '');
$city = trim($_GET['city'] ?? '');

if ($name == '' || $city == '') {
    print 'Заполните имя и город<br>';
    print '<a href="form.php">Вернуться к форме</a>';
} else {
    print $name . ', ваш город — ' . $city;
}
?>
    
</body>
</html>