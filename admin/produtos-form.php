<?php
include_once "config.inc.php"; 
?>
<link rel="stylesheet" href="../style.css">

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : null; 
$nome = "";
$preco = "";

// Se for edição, busca o produto
if ($id) {
    $sql = "SELECT * FROM produtos WHERE id = $id";
    $resultado = mysqli_query($conexao, $sql);
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $produto = mysqli_fetch_assoc($resultado);
        $nome = $produto['nome'];
        $preco = $produto['preco']; 
    }
}

// Quando o formulário é enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];

    // Ajusta preço para MySQL (remove ponto de milhar, vírgula -> ponto)
    $preco = str_replace('.', '', $preco);
    $preco = str_replace(',', '.', $preco);

    if ($id) {
        $sql = "UPDATE produtos SET nome='$nome', preco='$preco' WHERE id=$id";
    } else {
        $sql = "INSERT INTO produtos (nome, preco) VALUES ('$nome', '$preco')";
    }

    $salvar = mysqli_query($conexao, $sql);

    if ($salvar) {
        // Redireciona para a lista de produtos
        header("Location: http://localhost/prog.web/aula6/projeto1/index.php?pg=produtos-admin");
        exit;
    } else {
        echo "<h3>Erro ao salvar produto: " . mysqli_error($conexao) . "</h3>";
    }
}
?>

<div class="container">
    <h2><?= $id ? "Editar Produto" : "Cadastrar Produto" ?></h2>

    <form method="post" class="form-crud">
        <p>
            <label>Nome:</label><br>
            <input type="text" name="nome" value="<?= htmlspecialchars($nome) ?>" required>
        </p>

        <p>
            <label>Preço:</label><br>
            <input type="text" name="preco" value="<?= htmlspecialchars($preco) ?>" required>
        </p>

        <p>
            <input type="submit" value="<?= $id ? 'Atualizar' : 'Salvar' ?>" class="btn">
        </p>
    </form>
</div>
