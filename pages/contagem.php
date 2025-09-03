<?php
$starter = filter_input(INPUT_POST, 'starter', FILTER_VALIDATE_INT);
$valorFinal = filter_input(INPUT_POST, 'valorFinal', FILTER_VALIDATE_INT);
$passo = filter_input(INPUT_POST, 'passo', FILTER_VALIDATE_INT);
$contador = $starter;
$mensagem = '';
 
while ($contador <= $valorFinal) {
 
    if ($contador == $starter) {
        $mensagem .= $contador . "-INICIO<br>";
 
    } elseif ($contador + $passo > $valorFinal) {
        $mensagem .= $contador . "-FIM<br>";
    } else {
        $mensagem .= $contador . "<br>";
    }
 
    $contador += $passo;
}
 
 
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>Resultado</h2>
        <div class="resultado">
        <p><?= $mensagem ?></p>
        </div>
    </div>
</body>
</html>