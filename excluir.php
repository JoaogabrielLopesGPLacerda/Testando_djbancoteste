<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Remover Cliente</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Remover Cliente do Sistema</h2>

    <?php
    // Verifica se o botão foi clicado
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
        {
            
            include "conexao.php"; // Abre a conexão com o banco

            $id = $_POST['id_cliente']; // Recebe o ID digitado
            
            $sql = "DELETE FROM clientes WHERE clienteid = $id"; // Monta a ordem de exclusão

            // Executa a ordem no banco de dados
            if (mysqli_query($mysqli, $sql))
                {
                
                // Confere se alguma linha foi REALMENTE apagada
                if (mysqli_affected_rows($mysqli) > 0) 
                    {
                        echo "<h3 style='color: green;'> Cliente apagado com sucesso!</h3><hr>";
                    } 
                else 
                    {
                        echo "<h3 style='color: orange;'> Cliente não encontrado! Nenhuma alteração foi feita.</h3><hr>";
                    }

                } 
            else 
                {
                    echo "<h3 style='color: red;'> Erro ao tentar apagar: " . mysqli_error($mysqli) . "</h3><hr>";
                }
            mysqli_close($mysqli);
        }
    ?>
    
    <form action="" method="POST">
        <label>Digite o ID do cliente que deseja apagar:</label><br>
        <input type="number" name="id_cliente" required><br><br>
        
        <button type="submit">Apagar Cliente</button>
    </form>

    <br><br>
    <a href="index.php">
        <button type="button">Voltar para o Menu</button>
    </a>
</body>
</html>