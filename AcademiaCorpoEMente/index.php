<?php
include "conexao.php";
$result = $conn->query("SELECT * FROM alunos");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Academia Corpo e Mente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Academia Corpo e Mente</h1>
<h2>Lista de Alunos</h2>

<a href="cadastrar.php">+ Novo Aluno</a>

<table>
<tr>
    <th>Nome</th>
    <th>CPF</th>
    <th>Data</th>
    <th>Telefone</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['nome'] ?></td>
    <td><?= $row['cpf'] ?></td>
    <td><?= $row['data_nascimento'] ?></td>
    <td><?= $row['telefone'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>