<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Remover Cliente</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Remover Cliente do Sistema</h2>
    
    <form action="excluir.php" method="POST">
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