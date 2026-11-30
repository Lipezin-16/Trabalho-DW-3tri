<?php
session_start();

if (!isset($_SESSION['funcao']) || $_SESSION['funcao'] != 0) {
    header("Location: index.php");
}

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Lista de Pedidos</h2>

    <form action="list-pedido.php">

        Nome ou CPF do cliente: <br>

        <input type="text" name="valor" value="<?php echo $valor; ?>">

        <br><br>

        <input type="submit" value="Pesquisar">

    </form>

    <br>

    <table>
        <tr>
            <td>ID Pedido</td>
            <td>Nome do Cliente</td>
            <td>CPF</td>
            <td>Mesa</td>
            <td>Garçom</td>
            <td>Status</td>
            <td>Ação</td>
            <td>Ação</td>
            <td>Ação</td>
        </tr>

        <?php

        require_once "conexao.php";

        if ($valor != "") {

            $valor = "%" . $valor . "%";

            $sql = "SELECT Pedido.*, Mesa.nome AS mesa, Funcionario.nome AS garcom FROM Pedido INNER JOIN Mesa ON Pedido.id_mesa = Mesa.id_mesa INNER JOIN Funcionario ON Pedido.id_funcionario = Funcionario.id_funcionario WHERE Pedido.nome_cliente LIKE ? OR Pedido.cpf_cliente LIKE ?";

            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "ss", $valor, $valor);

        } else {

            $sql = "SELECT Pedido.*, Mesa.nome AS mesa, Funcionario.nome AS garcom FROM Pedido INNER JOIN Mesa ON Pedido.id_mesa = Mesa.id_mesa INNER JOIN Funcionario ON Pedido.id_funcionario = Funcionario.id_funcionario";

            $comando = mysqli_prepare($conexao, $sql);
        }

        mysqli_stmt_execute($comando);

        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $id = $linha['id_pedido'];
            $nome = $linha['nome_cliente'];
            $cpf = $linha['cpf_cliente'];
            $mesa = $linha['mesa'];
            $garcom = $linha['garcom'];
            $status = $linha['status'];

            echo "<tr>";
                echo "<td>$id</td>";
                echo "<td>$nome</td>";
                echo "<td>$cpf</td>";
                echo "<td>$mesa</td>";
                echo "<td>$garcom</td>";
                echo "<td>$status</td>";

                echo "<td><a href='detalhes_pedido.php?id=$id'>Visualizar pedido</a></td>";
                echo "<td><a href='editar-pedido.php?id=$id'>Editar</a></td>";
                echo "<td><a href='excluir-pedido.php?id=$id'>Excluir</a></td>";

            echo "</tr>";
        }

        ?>

    </table>

    <br>
    <a href="caixa.php">Voltar</a>

</body>
</html>
