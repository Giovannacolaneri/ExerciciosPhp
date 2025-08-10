<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex7</title>
</head>
<body>
    <?php
    echo "Diferenciando tipos com o var_dump() <br>";
    $v1 = 10;
    $v2 = "10";
    var_dump($v1 == $v2);
    var_dump($v1 === $v2);

    ?>
</body>
</html>