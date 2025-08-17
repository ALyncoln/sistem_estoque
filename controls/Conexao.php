<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conexão</title>
    
</head>
<body>

    <?php

            // Conexão com servidor

        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $dbnome = "localhost";
        $dbuser = "root";
        $dbsenha = "";
        $dbserver = "estoque";


        $conexao = @mysqli_connect($dbnome, $dbuser, $dbsenha, $dbserver);

            // Verificação da conexão

    /*

        if ($conexao) {
            echo "<div class='mensagem-sucesso'>Conexão bem-sucedida</div>";
            mysqli_close($conexao);
            
        } else {
            echo "<div class='mensagem-erro'>Erro na conexão: " . mysqli_connect_error() . "</div>";
        }

    */

    ?>

    <!-- <a href="../views/index.html"><button class="botao">Ir para o Sistema</button></a> -->
</body>
</html>