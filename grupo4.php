<?php
// Define o fuso horário do Brasil
date_default_timezone_set('America/Sao_Paulo');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Seminário PHP - Grupo 4</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f4; }
        .box { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; border-left: 5px solid #007BFF; }
        h2 { margin-top: 0; }
        code { background: #eee; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>

    <h1>Funções de Data e Hora no PHP</h1>

    <!-- FUNÇÃO TIME -->
    <div class="box">
        <h2>1. Função <code>time()</code></h2>
        <p><strong>O que faz:</strong> Mostra o total de segundos que se passaram desde 1970 até agora.</p>
        <p><strong>Resultado:</strong> <?php echo time(); ?> segundos.</p>
    </div>

    <!-- FUNÇÃO DATE -->
    <div class="box" style="border-left-color: #28a745;">
        <h2>2. Função <code>date()</code></h2>
        <p><strong>O que faz:</strong> Transforma o tempo em um formato fácil para humanos lerem.</p>
        <p><strong>Resultado:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
    </div>

</body>
</html>
