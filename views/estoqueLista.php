<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem dos Produtos</title>
    <link rel="stylesheet" href="../assets/style.lts.css">
</head>
<body>

        <!-- Consulta para obter produtos -->
    <?php 

        include_once("../controls/Conexao.php");
        
        $sql = "SELECT * FROM produtos";

        $result = mysqli_query($conexao, $sql);
    ?>

        <!-- Listagem dos produtos -->

    <section>
        <h2>
            Lista dos produtos
        </h2>

        <div>
            <table class="table">
                <thead>
                    <button onclick="window.location.href='index.html'">Voltar para a página inicial</button>
                    
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Preço</th>
                        <th scope="col">Quantidade</th>
                    </tr>

                </thead>
                <tbody>
                    <?php 

                        while($user_data = mysqli_fetch_assoc($result)) {

                            echo "<tr>"; 
                                echo "<td>" . $user_data["id"] . "</td>";
                                echo "<td>" . $user_data["nome"] . "</td>";
                                echo "<td>" . $user_data["preço"] . "</td>";
                                echo "<td>" . $user_data["quantidade"] . "</td>";
                          echo "</tr>";
                        }

                    ?>
                </tbody>
            </table>
        </div>
    </section>
</body>
</html>