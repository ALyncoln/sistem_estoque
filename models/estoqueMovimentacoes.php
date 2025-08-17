<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimentações de Estoque</title>
    <link rel="stylesheet" href="../assets/style_mov.css">
</head>
<body>
    <section>
        <h2>Movimentações de Estoque</h2>
        <div class="botoes">
            <button id="btnMovimentacao" onclick="toggleFormulario('formMovimentacao')">Registrar Movimentação</button>
        </div>
        <div id="formMovimentacao" class="formulario" style="display: none;">
            <form action="../controls/movsController.php" method="post">
                <select name="produto_id" required>
                    <option value="">Selecione o produto</option>
                    <?php 
                        include_once("../controls/Conexao.php");
        
                        $sql = "SELECT * FROM produtos";

                        $result = mysqli_query($conexao, $sql);

                        while($user_data = mysqli_fetch_assoc($result)) {

                            echo "<tr>";
                                echo "<td>" . "<option value='{$user_data['id']}'>" . htmlspecialchars($user_data['nome']) . "</td>";
                            echo "</tr>";
                        }
                    ?>
                 </select>
                <select name="tipo" required>
                    <option value="entrada">Entrada</option>
                    <option value="saida">Saída</option>
                </select>
                <input type="number" name="quantidade" placeholder="Quantidade" min="1" required>
                <input type="submit" value="Registrar" name="registrar">
            </form>
        </div>
        <button onclick="window.location.href='../views/index.html'">Voltar para a página inicial</button>
    </section>
    <script>
        function toggleFormulario(id) {
            const form = document.getElementById(id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>