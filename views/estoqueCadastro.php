<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar produtos</title>
    <link rel="stylesheet" href="../assets/style_cdt.css">
</head>
<body>

        <!-- Fazer o cadastramento de produtos -->
    <section>
        <header>
            <h2>
                Cadastrar Produtos
            </h2>
        </header>

        <form action="../controls/estoqueController.php" method="post">

        <input type="text" name="nome" id="nome" placeholder="Digite o nome do produto..." required>

        <input type="number" name="preco" id="preco" placeholder="insira o valor do produto..." min="0.01" step="0.01" required>

        <input type="number" name="quantidade" id="quantidade" placeholder="insira a quantidade de produtos..." min="0" max="100,000" step="1" required>

        <input type="submit" value="Cadastrar" name="btn">

        <button onclick="window.location.href='index.html'">Voltar para a página inicial</button>
        </form>
    </section>
</body>
</html>