<?php include './app/views/layouts/header.php'; ?>

<h2>Editar Produto</h2>

<form action="index.php?acao=editar&id=<?php echo htmlspecialchars($produto->id); ?>" method="post" class="form-container">
    <div class="form-group">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($produto->nome); ?>" required>
    </div>
    <div class="form-group">
        <label for="preco">Preço:</label>
        <input type="number" step="0.01" name="preco" id="preco" value="<?php echo htmlspecialchars($produto->preco); ?>" required>
    </div>
    <div class="form-group">
        <label for="categoria">Categoria:</label>
        <input type="text" name="categoria" id="categoria" value="<?php echo htmlspecialchars($produto->categoria); ?>" required>
    </div>
    <div class="form-group">
        <button type="submit" class="button">Atualizar</button>
        <a href="index.php" class="button cancel-button">Cancelar</a>
    </div>
</form>

<?php include './app/views/layouts/footer.php'; ?>