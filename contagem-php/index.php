<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contagem regressiva</title>
</head>
<body>
    <main>
        <?php 
            $cont = 10;
            do {
                echo "$cont<br>";
                $cont--;
            } while($cont >= 1);
        ?>
    </main>
</body>
</html>