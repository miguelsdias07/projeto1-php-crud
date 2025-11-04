<?php
$id = isset($_GET['id']) ? $_GET['id'] : null;

if($id){
    header("Location: produtos-form.php?id=$id");
    exit;
} else {
    header("Location: produtos-admin.php");
    exit;
}
?>
