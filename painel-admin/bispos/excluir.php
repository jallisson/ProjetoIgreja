<?php
require_once("../../conexao.php");
$id = @$_POST['id-excluir'];

$query = $pdo->query("DELETE FROM bispos where id = '$id'");

echo 'Excluído com Sucesso';
?>