<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Desativar Cliente</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Desativar Cliente (Exclusão Lógica)</h2>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") 
            {
                
                include "conexao.php";

                $id = $_POST['id_cliente']; 
                
                // Troca o ativo para 0 em vez de deletar
                $sql = "UPDATE clientes SET ativo = 0 WHERE clienteid = $id"; 

                if (mysqli_query($mysqli, $sql)) 
                    {
                        
                        // Confere se alguma linha foi alterada
                        if (mysqli_affected_rows($mysqli) > 0) 
                            {
                                echo "<h3 style='color: green;'> Cliente desativado com sucesso! (O registro continua salvo no banco)</h3><hr>";
                            } 
                        else 
                            {
                                echo "<h3 style='color: orange;'> Cliente não encontrado ou já estava desativado.</h3><hr>";
                            }
                    } 
                else 
                    {
                        echo "<h3 style='color: red;'> Erro ao tentar desativar: " . mysqli_error($mysqli) . "</h3><hr>";
                    }
                mysqli_close($mysqli);
        }
    ?>
    
    <form action="" method="POST">
        <label>Digite o ID do cliente que deseja desativar:</label><br>
        <input type="number" name="id_cliente" required><br><br>
        
        <button type="submit">Desativar Cliente</button>
    </form>

    <br><br>
    <a href="index.php">
        <button type="button">Voltar para o Menu</button>
    </a>
</body>
</html>