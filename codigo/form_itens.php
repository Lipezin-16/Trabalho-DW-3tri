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
    <title>faça seu pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
 <link rel="stylesheet" href="style.css">

</head>
<body>

    <h1>Escolha suas pizzas</h1>

    <?php
    require_once "conexao.php";

    $id_pedido = $_GET['id_pedido'];

    $sql = "SELECT * FROM Pizza";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);
    ?>

    <div class="caixa">

        <form action="salvar_itens.php" method="POST">

            <input type="hidden" name="id_pedido"
                   value="<?php echo $id_pedido; ?>">

            <div class="pizzas">

                <?php while ($linha = mysqli_fetch_assoc($resultado)) { ?>

                    <div class="pizza">

                        <img src="fotos_pizzas/fotos_pizzas/<?php echo $linha['id_pizza']; ?>.jpg">

                        <br><br>

                        <input type="checkbox"
                               name="id_pizza[]"
                               value="<?php echo $linha['id_pizza']; ?>">

                        <?php echo $linha['nome']; ?>

                        <br><br>

                        R$ <?php echo $linha['valor']; ?>

                        <br><br>

                        Quantidade:

                       <input type="number"
       name="quantidade[<?php echo $linha['id_pizza']; ?>]"
       min="1"
       placeholder="Qtd."
       style="width: 60px;">

                    </div>

                <?php } ?>

            </div>

            <br>

            <input type="submit" value="Finalizar pedido">

        </form>

    </div>

</body>
</html>
