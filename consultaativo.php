<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Listar Clientes</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Lista de Clientes Cadastrados</h2>
    
    <table border="1" style="border-collapse: collapse; width: 100%; text-align: left; padding: 5px;">
        <tr style="background-color: #f2f2f2;">
            <th>ID</th>
            <th>Nome</th> 
            <th>Endereço</th> 
            <th>Cidade</th> 
            <th>CEP</th> 
            <th>País</th> 
            <th>Email</th> 
            <th>Ação</th> </tr>
        
        <?php
            include ("conexao.php");
            
            $sql = "SELECT * FROM clientes WHERE ativo = 1";
            $query = mysqli_query($mysqli, $sql);

            while ($resultado = mysqli_fetch_array($query)) 
                {
                    $clienteid = $resultado['clienteid'];
                    $nome = $resultado['nome'];
                    $endereco = $resultado['endereco'];
                    $cidade = $resultado['cidade'];
                    $cep = $resultado['cep'];
                    $pais = $resultado['pais'];
                    $email = $resultado['email'];
                    
                    echo "<tr>";
                    echo "<td>$clienteid</td>";
                    echo "<td>$nome</td>";
                    echo "<td>$endereco</td>";
                    echo "<td>$cidade</td>";
                    echo "<td>$cep</td>";
                    echo "<td>$pais</td>";
                    echo "<td>$email</td>";
                    
                
                    // O link aponta para o formulário, leva o número do ID 
                    echo "<td>
                            <a href='alterar.php?id=$clienteid'>
                                <button type='button' style='cursor: pointer;'> Editar</button>
                            </a>
                        </td>";
                    
                    echo "</tr>";
                }
            mysqli_close($mysqli);
        ?>
    </table> 
    
    <br><br>
    <a href="index.php">
        <button type="button">Voltar ao Menu Principal</button>
    </a>

</body>
</html>