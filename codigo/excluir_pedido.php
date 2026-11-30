
<!DOCTYPE html>
<html>
<head>
    <title>Excluir pedido</title>
</head>
<body>

    <h1>Excluir pedido</h1>

    <?php
    require_once "conexao.php";

    $id = $_GET['id'];

    $sql = "DELETE FROM Itens_Pedido WHERE id_pedido = ?";
    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "i", $id);
    mysqli_stmt_execute($comando);

    $sql2 = "DELETE FROM Pedido WHERE id_pedido = ?";
    $comando2 = mysqli_prepare($conexao, $sql2);

    mysqli_stmt_bind_param($comando2, "i", $id);
    mysqli_stmt_execute($comando2);

    echo "Pedido excluído com sucesso!";
    ?>

    <br><br>

    <a href="listar_pedidos.php">Voltar aos pedidos</a>

</body>
</html>
