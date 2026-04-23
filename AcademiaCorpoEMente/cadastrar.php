<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Academia Corpo e Mente</h1>
<h2>Cadastrar Aluno</h2>

<a href="index.php">← Voltar</a>

<form action="salvar.php" method="POST">

    <label>Nome</label>
    <input type="text" name="nome" required>

    <label>CPF</label>
    <input type="text" name="cpf" required>

    <label>Data de Nascimento</label>
    <input type="date" name="data_nascimento" required>

    <label>Telefone</label>
    <input type="text" name="telefone">

    <button type="submit">Cadastrar</button>

</form>

</body>
</html>