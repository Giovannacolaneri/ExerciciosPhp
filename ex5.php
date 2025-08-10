<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex5</title>
</head>
<body>
    <?php 
echo "Calculando com as operações aritméticas (+, -, /, * e %): <br>";
$n1 = 500;
$n2 = 500;

$soma = $n1 + $n2;
echo "A soma dos dois numeros (n1= 500 e n2= 500) é : " . $soma . "<br>";

$subtracao = $n1 - $n2;
echo "A subtração dos dois numeros (n1= 500 e n2= 500) é : " . $subtracao . "<br>";

$divisao = $n1 / $n2;
echo "A divisão dos dois numeros (n1= 500 e n2= 500) é : " . $divisao . "<br>";

$multiplicacao = $n1 * $n2;
echo "A multiplicacao dos dois numeros (n1= 500 e n2= 500) é : " . $multiplicacao . "<br>";

$resto = $n1 % $n2;
echo "A resto da divisão dos dois numeros (n1= 500 e n2= 500) é : " . $resto . "<br>";
?> 
</body>
</html>