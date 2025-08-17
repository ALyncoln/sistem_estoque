<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatorio do estoque</title>
    <link rel="stylesheet" href="../assets/style_rel.css">
</head>
<body>
    <section>
        <!-- Consulta para obter produtos -->
        <?php 
            include_once("../controls/Conexao.php");
            
            $sql = "SELECT * FROM produtos WHERE `quantidade` > 0";
            $result = mysqli_query($conexao, $sql);
        ?>

        <!-- Relatórios dos produtos -->
        <header>
            <h2>Relatório dos Produtos</h2>
        </header>

        <div>
        <table class="table">
            <thead>
                <button onclick="window.location.href='index.html'">Voltar para a página inicial</button>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Preço</th>
                    <th scope="col">Quantidade</th>
                </tr>
            </thead>
            <tbody>

                <?php 

                    while($user_data = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($user_data["nome"]) . "</td>";
                        echo "<td>R$ " . number_format($user_data["preço"], 2, ',', '.') . "</td>";
                        echo "<td>" . $user_data["quantidade"] . "</td>";
                        echo "</tr>";
                    }
                    mysqli_close($conexao);

                ?>
            </tbody>
        </table>
        </div>
    </section>
</body>
</html>