<?php
include "menu.php";
?>
<link rel="stylesheet" href="style.css">

<div class="container">
<?php
  // Verifica se existe o parâmetro ?pg
  if (isset($_GET['pg'])) {
      $pg = $_GET['pg'];

      // Caminhos possíveis
      $arquivo_raiz = "$pg.php";
      $arquivo_admin = "admin/$pg.php"; 
      $arquivo_clientes = "clientes-admin/$pg.php"; 
      $arquivo_produtos = "produtos-admin/$pg.php"; 

      // Verifica em qual local o arquivo existe
      if (file_exists($arquivo_raiz)) {
          include $arquivo_raiz;
      } elseif (file_exists($arquivo_admin)) {
          include $arquivo_admin;
      } elseif (file_exists($arquivo_clientes)) {
          include $arquivo_clientes;
      } elseif (file_exists($arquivo_produtos)) {
          include $arquivo_produtos;
      } else {
          echo "<h2>Página não encontrada!</h2>";
      }
  } else {
      // Página inicial padrão
      echo "<h1>Bem-vindo ao Projeto CRUD</h1>";
      echo "<p>Use o menu acima para navegar.</p>";
  }
?>
</div>

<footer>
  <p>Projeto CRUD PHP &copy; 2025</p>
</footer>
