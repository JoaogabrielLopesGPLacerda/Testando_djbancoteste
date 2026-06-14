<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Buscar e Alterar Cliente</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <h2>Buscar Cliente para Alterar</h2>

    <?php
        // Testa se o formulário de atualização foi enviado
        if ($_SERVER["REQUEST_METHOD"] == "POST") 
            {
                include "conexao.php";

                $id = $_POST['id_cliente'];
                $nome = $_POST['nome'];
                $endereco = $_POST['endereco'];
                $cidade = $_POST['cidade'];
                $cep = $_POST['cep'];
                $pais = $_POST['pais'];
                $email = $_POST['email'];
                $ativo = $_POST['ativo'];

                $sql_update = "UPDATE clientes SET nome='$nome', endereco='$endereco', cidade='$cidade', cep='$cep', pais='$pais', email='$email', ativo=$ativo WHERE clienteid = $id";

                if (mysqli_query($mysqli, $sql_update)) 
                    {
                        echo "<h3 style='color: green;'> Cliente atualizado com sucesso!</h3><hr>";
                    } 
                else 
                    {
                        echo "<h3 style='color: red;'> Erro ao atualizar: " . mysqli_error($mysqli) . "</h3><hr>";
                    }

                // Salva o id buscado para mostrar o formulário de edição atualizado
                $id_busca = $id;
            }
        // Se não foi POST, mas o usuário digitou o ID na caixinha de busca 
        elseif (isset($_GET['id'])) 
            {
                include "conexao.php";
                $id_busca = $_GET['id'];
            }
    ?>

    <form action="" method="GET">
        <label>ID do Cliente:</label>
        <input type="number" name="id" required>
        <button type="submit">Buscar Cliente</button>
    </form>

    <hr>
    <?php
        // Se o ID do cliente foi definido, busca os dados para mostrar no formulário de edição
        if (isset($id_busca)) 
            {
                $sql = "SELECT * FROM clientes WHERE clienteid = $id_busca";
                $query = mysqli_query($mysqli, $sql);

                if (mysqli_num_rows($query) > 0) 
                    {
                        $cliente = mysqli_fetch_array($query);
    ?>

                        <h3>Editando os dados de: <span style="color: blue;"><?php echo $cliente['nome']; ?></span></h3>

                        <form action="" method="POST">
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

                            <label>Status do Cliente:</label><br>
                            <select name="ativo">
                                <option value="1" <?php if ($cliente['ativo'] == 1) echo 'selected'; ?>>Ativo (Visível na lista)</option>
                                <option value="0" <?php if ($cliente['ativo'] == 0) echo 'selected'; ?>>Inativo (Escondido da lista)</option>
                            </select><br><br>

                            <button type="submit">Salvar Alterações</button>
                        </form>

    <?php
                    } 
                else 
                    {
                        echo "<h3 style='color: orange;'> Cliente não encontrado com esse ID!</h3>";
                    }

                mysqli_close($mysqli);
            }
    ?>

    <br><br>
    <a href="index.php">
        <button type="button">Voltar para o Menu</button>
    </a>
</body>

</html>