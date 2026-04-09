<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>

<style>
    body {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .textOne {
        font-size: 50px;
    }

    .textTwo {
        font-size: 30px;
    }

    .buttonAdd {
        margin-right: 20px ;
        border-radius: 10px;
    }

    .viewTab {
        display: flex;
        margin-top: 50px;
        align-items: center;
    }

</style>


<body>
    <?php
    include 'config.php';
    ?>
    <h2 class="textOne">Controle de Produtos</h2>
    <h3 class="textTwo">Lista de Produtos</h3>
    <view class="viewTab">
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Produtos</th>
                <th>Descricao</th>
                <th>Valor</th>
                <th>Ações</th>
            </tr>

            <a href="create.php">
                <button class="buttonAdd">Novo Produto</button>
            </a>
    </view>
    <?php
    $stmt = $conn->query("SELECT id, produtos, descricao, valor FROM crud_produtos");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['produtos']}</td>
        <td>{$row['descricao']}</td>
        <td>{$row['valor']}</td>
        <td>
            <a href='update.php?produtos={$row['produtos']}'>
                <button class>Editar</button>
            </a>
            <a href='delete.php?produtos={$row['produtos']}'>
                <button>Excluir</button>
            </a>
        </td>
    </tr>";
    }
    ?>
    </table>
</body>

</html>