<?php
include_once "config.inc.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $preco = $_POST["preco"];

    $sql = "INSERT INTO produtos (nome, preco) VALUES ('$nome', '$preco')";
    $inserir = mysqli_query($conexao, $sql);

    if ($inserir) {
        // Redireciona corretamente para o index fora da pasta admin
        header("Location: ../index.php?pg=produtos-admin");
        exit;
    } else {
        echo "<h2>Erro ao cadastrar produto.</h2>";
        echo "<p>" . mysqli_error($conexao) . "</p>";
        echo "<a href='../index.php?pg=produtos-admin'>Voltar</a>";
    }
} else {
    echo "<h2>Método de envio inválido.</h2>";
    echo "<a href='../index.php?pg=produtos-admin'>Voltar</a>";
}
?>
