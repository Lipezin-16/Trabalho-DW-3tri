<?php

session_start();

require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM Funcionario WHERE email = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "s", $email);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$linha = mysqli_fetch_array($resultado);

if ($linha && $senha == $linha['senha']) {

    $_SESSION['email'] = $linha['email'];
    $_SESSION['nome'] = $linha['nome'];
    $_SESSION['id_funcionario'] = $linha['id_funcionario'];
    $_SESSION['funcao'] = $linha['funcao'];

    if ($linha['funcao'] == 1) {
        header("Location: garcom.php");
    } else {
        header("Location: caixa.php");
    }

} else {

    echo "<script>
        alert('Email ou senha incorretos!');
        window.location.href = 'index.php';
    </script>";

}

?>
