<?php include "menu.php"; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Contato</h2>
  <p>Envie sua mensagem para: <strong>contato@empresa.com</strong></p>

  <form method="post" action="#">
    <p><label>Nome:</label><br>
    <input type="text" name="nome" required></p>

    <p><label>Email:</label><br>
    <input type="email" name="email" required></p>

    <p><label>Mensagem:</label><br>
    <textarea name="mensagem" rows="5" required></textarea></p>

    <p><input type="submit" value="Enviar"></p>
  </form>
</div>

