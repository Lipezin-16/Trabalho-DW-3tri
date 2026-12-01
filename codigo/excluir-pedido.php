<?php
session_start();

require_once "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM Itens_Pedido WHERE id_pedido = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$sql = "DELETE FROM Pagamento WHERE id_pedido = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$sql = "DELETE FROM Pedido WHERE id_pedido = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

if ($_SESSION['funcao'] == 1) {
    header("Location: listar_pedido.php");
} else {
    header("Location: list-pedido.php");
}
?>

