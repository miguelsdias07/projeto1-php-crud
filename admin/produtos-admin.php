<?php
include_once "config.inc.php";
?>
<link rel="stylesheet" href="../style.css">

<h2>Produtos</h2>
<a class="btn" href="admin/produtos-form.php">Novo Produto</a>


<?php
$resultado = mysqli_query($conexao, "SELECT * FROM produtos ORDER BY id ASC");
?>

<table class="tabela">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nome'] ?></td>
            <td>R$ <?= number_format($row['preco'], 2, ',', '.') ?></td>
            <td>
                <a class="btn" href="admin/produtos-form.php?id=<?= $row['id'] ?>">Editar</a>
            <a class="btn" href="admin/produtos-excluir.php?id=<?= $row['id'] ?>" onclick="return confirm('Deseja realmente excluir este produto?')">Excluir</a>

            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
