<?php include './app/views/layouts/header.php'; ?>

<h2>Lista de Produtos</h2>
<a href="index.php?acao=criar" class="button add-button">Adicionar Novo Produto</a>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Preço</th>
            <th>Categoria</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nome']); ?></td>
                <td>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                <td class="actions">
                    <a href="index.php?acao=editar&id=<?php echo $row['id']; ?>" class="button edit-button">Editar</a>
                    <a href="index.php?acao=deletar&id=<?php echo $row['id']; ?>" class="button delete-button" onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include './app/views/layouts/footer.php'; ?>