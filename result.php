<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$name = $_GET['name'] ?? '';
$city = $_GET['city'] ?? '';

if (trim($name) == '' || trim($city) == '') {
    print 'Заполните имя и город<br>';
    print '<a href="form.php">Вернуться к форме</a>';
} else {
    print $name . ', ваш город — ' . $city;
}
?>
    
</body>
</html>