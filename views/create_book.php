<!DOCTYPE html>
<html>
<head>
    <title>Adicionar Livro</title>
</head>
<body>
    <h2>➕ Adicionar Novo Livro</h2>

    <form action="index.php?action=store" method="POST">
        <label>Título do Livro:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Autor:</label><br>
        <input type="text" name="autor" required><br><br>

        <label>Ano:</label><br>
        <input type="number" name="ano" required><br><br>

        <button type="submit">Salvar Livro</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>