
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
print_r($_GET);

$name = $_GET['name'] ?? '';

if (trim($name) == '') {
    print 'Привет, гость!';
} else {
    print 'Привет, ' . $name . '!';
}
?>
    
</body>
</html>