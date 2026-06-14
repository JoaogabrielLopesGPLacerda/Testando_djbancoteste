<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Cliente</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Cadastrar Novo Cliente</h2>

    <?php
    // Verifica se o formulário foi enviado
        if ($_SERVER["REQUEST_METHOD"] == "POST") 
            {
                
                include "conexao.php"; // Abre a conexão com o banco

                $nome = $_POST['nome'];
                $endereco = $_POST['endereco'];
                $cidade = $_POST['cidade'];
                $cep = $_POST['cep'];
                $pais = $_POST['pais'];
                $email = $_POST['email'];

                // Monta a ordem de inserção
                $sql = "INSERT INTO clientes (nome, endereco, cidade, cep, pais, email, ativo) 
                        VALUES ('$nome', '$endereco', '$cidade', '$cep', '$pais', '$email', 1)";

                // executa a ordem no banco de dados
                if (mysqli_query($mysqli, $sql)) {
                    echo "<h3 style='color: green;'> Cliente cadastrado com sucesso!</h3><hr>";
                } else {
                    echo "<h3 style='color: red;'> Erro ao cadastrar: " . mysqli_error($mysqli) . "</h3><hr>";
                }
                mysqli_close($mysqli);
            }
   
    ?>

    <form action="" method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco"><br><br>

        <label>Cidade:</label><br>
        <input type="text" name="cidade"><br><br>

        <label>CEP:</label><br>
        <input type="text" name="cep"><br><br>

        <label>País:</label><br>
        <input type="text" name="pais"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"><br><br>

        <button type="submit">Salvar Cliente</button>
    </form>

    <br><br>
    <a href="index.php">
        <button type="button">Voltar para o Menu</button>
    </a>
</body>
</html>