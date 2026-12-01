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
    <title>Alterar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
 <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Alterar pedido</h1>

    <?php
    require_once "conexao.php";

    $id = $_GET['id'];

    $sql = "SELECT * FROM Pedido WHERE id_pedido = ?";
    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "i", $id);
    mysqli_stmt_execute($comando);

    $resultado = mysqli_stmt_get_result($comando);
    $linha = mysqli_fetch_assoc($resultado);

    if ($linha == false) {
        echo "Pedido não encontrado!";
    } else {
    ?>

    <form action="salvar_alteracao.php" method="POST">

        <input type="hidden" name="id_pedido"
        value="<?php echo $linha['id_pedido']; ?>">

        Nome do cliente:
        <input type="text" name="nome_cliente"
        value="<?php echo $linha['nome_cliente']; ?>">

        <br><br>

        CPF:
        <input type="text" name="cpf_cliente"
        value="<?php echo $linha['cpf_cliente']; ?>">

        <br><br>

        Mesa:
        <input type="number" name="id_mesa"
        value="<?php echo $linha['id_mesa']; ?>">

        <br><br>

        Funcionário:
        <input type="number" name="id_funcionario"
        value="<?php echo $linha['id_funcionario']; ?>">

        <br><br>

        Status:
        <select name="status">
            <option value="Pendente">Pendente</option>
            <option value="Em preparo">Em preparo</option>
            <option value="Pronto">Pronto</option>
            <option value="Entregue">Entregue</option>
        </select>

        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

    <?php } ?>

</body>
</html>
