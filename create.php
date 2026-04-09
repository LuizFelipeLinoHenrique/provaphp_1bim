<?php
include 'config.php';

if ($_POST) {
    $produto    = $_POST['produtos'];
    $descricao  = $_POST['descricao'];
    $valor      = $_POST['valor'];

    $stmt = $conn->prepare('INSERT INTO crud_produtos (produtos, descricao, valor) VALUES (?, ?, ?)');
    $stmt->execute([$produto, $descricao, $valor]);

    header("Location: index.php");
}

?>

<h2>Novo Produto</h2>

<form method="post">

    Produto: <input type="text" name="produtos" required><br>
    Descricao: <input type="text" name="descricao" required><br>
    Valor: <input type="number" name="valor" required><br>

    <button type="submit">Salvar</button>



</form>

<br>

<a href="index.php">
    <button type="submit">Cancelar</button>
</a>