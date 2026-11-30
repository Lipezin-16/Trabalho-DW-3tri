
<?php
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

header("Location: listar_pedido.php");

?>
