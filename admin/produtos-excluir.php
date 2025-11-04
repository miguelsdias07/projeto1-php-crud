<?php
include_once "config.inc.php";

?>
<link rel="stylesheet" href="style.css">
<?php

$id = isset($_GET['id']) ? $_GET['id'] : null;

if($id){
    mysqli_query($conexao, "DELETE FROM produtos WHERE id=$id");
}

header("Location: produtos-admin.php");
exit;
?>
