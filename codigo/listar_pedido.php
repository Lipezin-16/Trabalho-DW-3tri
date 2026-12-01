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
    <title>pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
 <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Pedidos cadastrados</h1>

    <?php
    require_once "conexao.php";

    $sql = "SELECT * FROM Pedido ORDER BY id_pedido DESC";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);

    while ($linha = mysqli_fetch_assoc($resultado)) {
    ?>

        <hr>

        <h3>Pedido <?php echo $linha['id_pedido']; ?></h3>

        Nome: <?php echo $linha['nome_cliente']; ?><br>
        CPF: <?php echo $linha['cpf_cliente']; ?><br>
        Mesa: <?php echo $linha['id_mesa']; ?><br>
        Funcionário: <?php echo $linha['id_funcionario']; ?><br>
        Status: <?php echo $linha['status']; ?><br>

        <h4>Pizzas:</h4>

        <?php
        $id_pedido = $linha['id_pedido'];

        $sql2 = "SELECT Pizza.nome, Pizza.valor, Itens_Pedido.quantidade
                 FROM Itens_Pedido
                 INNER JOIN Pizza ON Itens_Pedido.id_pizza = Pizza.id_pizza
                 WHERE Itens_Pedido.id_pedido = ?";

        $comando2 = mysqli_prepare($conexao, $sql2);
        mysqli_stmt_bind_param($comando2, "i", $id_pedido);
        mysqli_stmt_execute($comando2);
        $resultado2 = mysqli_stmt_get_result($comando2);

        while ($pizza = mysqli_fetch_assoc($resultado2)) {
            echo $pizza['nome'];
            echo " - Quantidade: " . $pizza['quantidade'];
            echo " - R$ " . $pizza['valor'];
            echo "<br>";
        }
        ?>

        <br>

        <a href="alterar_pedido.php?id=<?php echo $linha['id_pedido']; ?>">
            Alterar
        </a>

        |

        <a href="excluir-pedido.php?id=<?php echo $linha['id_pedido']; ?>"
           onclick="return confirm('Deseja excluir este pedido?')">
            Excluir
        </a>

        <br><br>
        

    <?php } ?>

</body>
</html>
