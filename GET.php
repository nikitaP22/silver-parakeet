<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
print '<pre>';
print_r($_GET);
print '</pre>';

$name = $_GET['name'] ?? '';
$name = trim($name);

if ($name == '') {
    print 'Привет, гость!';
} else {
    print 'Привет, ' . $name . '!';
}
?>
    
</body>
</html>
