<?php
session_start();

if (!isset($_SESSION['funcao']) || $_SESSION['funcao'] != 1) {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>salvar alteracao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
 <link rel="stylesheet" href="style.css">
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

    <a href="listar_pedido.php">Voltar aos pedidos</a>

</body>
</html>
