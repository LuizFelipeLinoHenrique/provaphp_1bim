<?php
include 'config.php';

$produto_atual = @$_GET['produtos'];
//var_dump($produto_atual);
//exit; 

// PARA TESTAR SE O GET ESTÁ PEGANDO CERTO
// NULL NA TELA = ERRADO
// SE APARECER O ITEM ESTÁ CORRETO

if ($_POST) {
    $produto = @$_POST['produtos'];
    $descricao = @$_POST['descricao'];
    $valor = @$_POST['valor'];

    $stmt = $conn->prepare("UPDATE crud_produtos SET produtos=?, descricao=?, valor=? WHERE produtos=?");
    $stmt->execute([$produto, $descricao, $valor, $produto_atual]);

    header("Location: index.php");
}

$stmt = $conn->prepare("SELECT * FROM crud_produtos WHERE produtos = ?");
$stmt->execute([$produto_atual]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo "Produto não encontrado!";
    exit;
}
?>

<h2>Editar Produto</h2>

<form method="POST">

    Produto: <input type="text" name="produtos" value="<?= htmlspecialchars($row['produtos']) ?>"><br>
    Descricao: <input type="text" name="descricao" value="<?= htmlspecialchars($row['descricao']) ?>"><br>
    Valor: <input type="number" name="valor" value="<?= htmlspecialchars($row['valor']) ?>"><br>

    <button type="submit">Atualizar</button>

</form>

<a href="index.php">
    <button type="submit">Cancelar</button>
</a>