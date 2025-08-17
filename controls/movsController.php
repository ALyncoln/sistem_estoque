<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processar Movimentação</title>
    <link rel="stylesheet" href="../assets/style_mct.css">
</head>
<body>
    <section>
        <h2>Resultado da Movimentação</h2>
        <div class="mensagem">
            <?php
            if (isset($_POST["registrar"])) {
                include_once("../controls/Conexao.php");

                $tipo = $_POST["tipo"];
                $id = $_POST["produto_id"];
                $quantidade = $_POST["quantidade"];

                $query = "SELECT quantidade FROM produtos WHERE id = $id";
                $result = mysqli_query($conexao, $query);

             
                $row = mysqli_fetch_assoc($result);
                $quantidade_atual = $row["quantidade"];

                    if ($tipo === "entrada") {
                        $sql = "UPDATE produtos SET quantidade = quantidade + $quantidade WHERE id = $id";

                        if (mysqli_query($conexao, $sql)) {
                            echo "<p class='sucesso-entrada'>A quantidade total desse produto foi aumentada!</p>";
                        }

                    } elseif ($tipo === "saida" && $quantidade <= $quantidade_atual) {
                        $sql = "UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $id";

                        if (mysqli_query($conexao, $sql)) {
                            echo "<p class='sucesso-saida'>A quantidade total desse produto foi diminuída!</p>";
                        }

                    } else {
                        echo "<p class='erro'>Você não pode retirar esse valor!</p>";
                    }
                } 
            ?>
        </div>
        <button onclick="window.location.href='../views/index.html'">Voltar para a página inicial</button>
    </section>
</body>
</html>