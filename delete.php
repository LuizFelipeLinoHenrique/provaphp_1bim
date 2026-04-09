<?php
include 'config.php';

$produto_atual = $_GET['produtos'];

$stmt = $conn->prepare("DELETE FROM crud_produtos WHERE produtos=?");
$stmt->execute([$produto_atual]);

header("Location: index.php");
