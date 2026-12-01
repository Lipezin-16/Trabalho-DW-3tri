<?php

require_once "conexao.php";

$id_pedido = $_POST['id_pedido'];

if (isset($_POST['id_pizza'])) {

    $pizzas = $_POST['id_pizza'];
    $quantidades = $_POST['quantidade'];

    $i = 0;

    while ($i < count($pizzas)) {

        $id_pizza = $pizzas[$i];

        $quantidade = $quantidades[$id_pizza];

        if ($quantidade == "") {
            $quantidade = 1;
        }

        $sql = "INSERT INTO Itens_Pedido (id_pedido, id_pizza, quantidade) VALUES (?, ?, ?)";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param($comando, "iii", $id_pedido, $id_pizza, $quantidade);

        mysqli_stmt_execute($comando);

        $i++;
    }
}

echo "<h1>Pedido realizado com sucesso!</h1>";

?>

<br><br>

<a href="garcom.php">
    <button>Voltar para Garçom</button>
</a>