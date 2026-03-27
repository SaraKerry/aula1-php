<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aula PHP</title>
</head>
<body>
    <h1>Aula de PHP</h1>
<?php
//=receber ==igual ===igual no conteudo e tipo da variavel
$nome="Sara ";
$valor1=12;
$valor2=20;
$nomes= array("Sara","Marcus","Ruby");
$soma=$valor1+$valor2;

echo($nome);
var_dump($nomes);

//loop com texto
$colors=array("red","green","blue","yellow");

foreach($colors as $value){
    echo "$value <br>";
}
//loop com numeros
for ($x=0; $x <=10 ; $x++) { 
   echo "The number is: $x <br>";
}
//opções
$favcolor="red";
switch ($favcolor) {
    case "red":
        echo "Your favorite color is red!";
        break;
    case "blue":
        echo "Your favorite color is blue!";
        break;
         case "green":
        echo "Your favorite color is green!";
        break;
    default:
        echo "Your favorite color is neither red, blue, nor green!";
}
//if
$t=date("H");

if ($t<"10") {
    echo "Have a good morning!";
}elseif ($t <"20") {
    echo"Have a good day";
}else {
    echo "Have a good night!";
}
//ternario no php
$a=13;
$b=$a<10? "Hello":"Good Bye";
echo $b;
//if dentro de if
$a=13;
if ($a>10) {
    echo"Above 10";
    if ($a>20) {
        echo "and also above 20";
    }else {
        echo "but not above 20";
    }
}
?>
</body>
</html>