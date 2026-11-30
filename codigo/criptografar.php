<?php
require_once "conexao.php";

$sql = "SELECT * FROM Funcionario";

$resultado = mysqli_query($conexao, $sql);

while ($linha = mysqli_fetch_array($resultado)) {

    $id = $linha['id_funcionario'];
    $senha = $linha['senha'];

    $nova_senha = password_hash($senha, PASSWORD_DEFAULT);

    $sql2 = "UPDATE Funcionario SET senha = ? WHERE id_funcionario = ?";

    $comando = mysqli_prepare($conexao, $sql2);

    mysqli_stmt_bind_param($comando, "si", $nova_senha, $id);

    mysqli_stmt_execute($comando);
}

?>