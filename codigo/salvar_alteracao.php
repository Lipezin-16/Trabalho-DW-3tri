
<!DOCTYPE html>
<html>
<head>
    <title>Salvar alteração</title>
</head>
<body>

    <h1>Salvando alterações</h1>

    <?php
    require_once "conexao.php";

    $id = $_POST['id_pedido'];
    $nome = $_POST['nome_cliente'];
    $cpf = $_POST['cpf_cliente'];
    $mesa = $_POST['id_mesa'];
    $funcionario = $_POST['id_funcionario'];
    $status = $_POST['status'];

    $sql = "UPDATE Pedido SET nome_cliente = ?, cpf_cliente = ?,
            id_mesa = ?, id_funcionario = ?, status = ?
            WHERE id_pedido = ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ssiisi",
    $nome, $cpf, $mesa, $funcionario, $status, $id);

    mysqli_stmt_execute($comando);

    echo "Pedido alterado com sucesso!";
    ?>

    <br><br>

    <a href="listar_pedidos.php">Voltar aos pedidos</a>

</body>
</html>
