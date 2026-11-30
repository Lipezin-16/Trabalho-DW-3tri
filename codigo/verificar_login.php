<?php
require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM Funcionario WHERE email = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "s", $email);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$linha = mysqli_fetch_array($resultado);

if ($linha && password_verify($senha, $linha['senha'])) {

    $nome = $linha['nome'];
    $email = $linha['email'];
    $id_funcionario = $linha['id_funcionario'];
    $funcao = $linha['funcao'];

    session_start();

    $_SESSION['email'] = $email;
    $_SESSION['nome'] = $nome;
    $_SESSION['id_funcionario'] = $id_funcionario;
    $_SESSION['funcao'] = $funcao;

    if ($funcao == 1) {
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