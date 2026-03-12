<h2>Lista de Livros</h2>
<table border="1">
    <tr>
        <th>Título</th>
        <th>Autor</th>
        <th>Ano</th>
        <th>Ações</th>
    </tr>
    <?php foreach ($livros as $livro): ?>
    <tr>
        <td><?php echo $livro['titulo']; ?></td>
        <td><?php echo $livro['autor']; ?></td>
        <td><?php echo $livro['ano']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $livro['id']; ?>">Editar</a> | 
            <a href="delete.php?id=<?php echo $livro['id']; ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<br>
<a href="index.php?action=create">Adicionar Novo Livro</a>