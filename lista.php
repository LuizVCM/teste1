
<?php
include "conex.php"; // conecta no banco
$sql = "SELECT * FROM  insumos"; // faz o select no banco
$result = mysqli_query($con, $sql); // verifica  a conexção com o banco
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Itens</title>
</head>
<body>
    <?php if (mysqli_num_rows($result) > 0): ?>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Preço R$</th>
                <th>Descrição</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['nome']; ?></td>
                    <td>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo $row['descricao']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Nenhum insumo encontrado.</p>
<?php endif; ?>
</body>
</html>
