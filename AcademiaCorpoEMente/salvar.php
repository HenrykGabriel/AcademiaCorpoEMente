<?php
include "conexao.php";

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$data = $_POST['data_nascimento'];
$tel = $_POST['telefone'];

$sql = "INSERT INTO alunos (nome, cpf, data_nascimento, telefone)
VALUES ('$nome', '$cpf', '$data', '$tel')";

$conn->query($sql);

header("Location: index.php");
exit;
?>