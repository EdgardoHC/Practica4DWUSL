<?php
$cdn = file_get_contents("view/resources/cdns.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?=$cdn?>
</head>
<body>
    <h4>Tabla categorias -BD NorthWind</h4>
    <hr>
    <div style="margin: auto; width: 50%;">
        <h4>Tabla Categorias</h4><hr>
        <div id=contenido></div>
    </div>
</body>
</html>

