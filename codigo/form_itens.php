
<!DOCTYPE html>
<html>
<head>
    <title>Faça seu pedido</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        .caixa {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            max-width: 1100px;
            margin: auto;
            box-shadow: 0 2px 10px #ccc;
        }

        .pizzas {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pizza {
            width: 200px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #fff;
        }

        .pizza img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
        }

        input[type=submit] {
            background-color: #234b75;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }
    </style>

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
