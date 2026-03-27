<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 01</title>
</head>
<body>
    <h1>musica coelhinho da páscoa</h1>
    <?php
    $musica= array("Coelhinho da páscoa que trazes pra mim","Um ovo","dois ovos","três ovos assim","Coelhinho da páscoa que cor eles tem","Azul","Amarelo","Vermelho também","","",);
    foreach ($musica as $value) {
        echo "$value <br>";
    }
    ?>
</body>
</html>