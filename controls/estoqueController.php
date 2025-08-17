<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estoqueController</title>
    <link rel="stylesheet" href="../assets/style_ctl.css">
</head>
<body>
    <section>
        <?php 
        
            // Verificacão de envio do cadastro
        
            /*
                if(isset($_POST["btn"])) {
                    echo "Deu bom";

                } else {
                    echo "Deu ruim";
                }
            */

            include_once("Conexao.php");

            $nome = $_POST["nome"];
            $preco = $_POST["preco"];
            $quantidade = $_POST["quantidade"];

            $sql = "INSERT INTO `produtos` 
            (`nome`, `preço`, `quantidade`) 
            VALUES ('$nome', '$preco', '$quantidade')";
            
            // Visualização do cadastramento
    
            if (mysqli_query($conexao, $sql)) {
                echo "<b> $nome cadastrado com sucesso </b>";

            } else {
                echo "<b> Erro ao  tentar cadastrar $nome </b>";
            }

        ?>

        <button onclick="window.location.href='../views/index.html'">Voltar para a página inicial</button>

    </section>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mensagem = document.querySelector('b');
            if (mensagem) {
                if (mensagem.textContent.includes('cadastrado com sucesso')) {
                    mensagem.classList.add('sucesso');
                } else if (mensagem.textContent.includes('Erro ao tentar cadastrar')) {
                    mensagem.classList.add('erro');
                }
            }
        });
    </script>
</body>
</html>