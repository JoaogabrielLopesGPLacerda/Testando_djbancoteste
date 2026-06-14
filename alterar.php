<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Cliente</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Alterar Dados do Cliente</h2>

    <?php
        include "conexao.php";

        // Pega o ID 
        $id = $_GET['id'];

        // Busca no banco os dados atuais do cliente
        $sql = "SELECT * FROM clientes WHERE clienteid = $id";
        $query = mysqli_query($mysqli, $sql);
        
        // Transforma a resposta do banco em variáveis para poder usar no HTML
        $cliente = mysqli_fetch_array($query);
        mysqli_close($mysqli);
    ?>

    <form action="atualizar.php" method="POST">
        
        <input type="hidden" name="id_cliente" value="<?php echo $cliente['clienteid']; ?>">
        
        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo $cliente['nome']; ?>" required><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco" value="<?php echo $cliente['endereco']; ?>"><br><br>

        <label>Cidade:</label><br>
        <input type="text" name="cidade" value="<?php echo $cliente['cidade']; ?>"><br><br>

        <label>CEP:</label><br>
        <input type="text" name="cep" value="<?php echo $cliente['cep']; ?>"><br><br>

        <label>País:</label><br>
        <input type="text" name="pais" value="<?php echo $cliente['pais']; ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $cliente['email']; ?>"><br><br>

        <button type="submit">Salvar Alterações</button>
    </form>

    <br><br>
    <a href="index.php">
        <button type="button">Cancelar e Voltar</button>
    </a>
    
</body>
</html>