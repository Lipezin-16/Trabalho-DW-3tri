<?php
session_start();

if (!isset($_SESSION['funcao']) || $_SESSION['funcao'] != 1) {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>

<body>

<h1>Cadastrar Pedido</h1>

<?php
require_once("conexao.php");
?>

<div class="caixa">

    <form action="salvar_pedido.php" method="post">

        Nome do cliente:<br>
        <input type="text" name="nome_cliente" required>
        <br><br>

        CPF do cliente:<br>
        <input type="text" name="cpf_cliente" maxlength="11" required>
        <br><br>

        Escolher Mesa:<br>

        <select name="id_mesa" required>
            <option value="">Escolha a mesa</option>

            <?php
            $sql = "SELECT * FROM Mesa";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $resultado = mysqli_stmt_get_result($comando);

            while ($mesa = mysqli_fetch_assoc($resultado)) {
            ?>

                <option value="<?php echo $mesa['id_mesa']; ?>">
                    <?php echo $mesa['nome']; ?>
                </option>

            <?php
            }
            ?>

        </select>

        <br><br>

        Escolher Funcionário:<br>

        <select name="id_funcionario" required>
            <option value="">Escolha o funcionário</option>

            <?php
            $sql = "SELECT * FROM Funcionario";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $resultado = mysqli_stmt_get_result($comando);
            $sql = "SELECT * FROM Funcionario WHERE funcao = 1";

            $resultado = mysqli_query($conexao, $sql);

            while ($funcionario = mysqli_fetch_assoc($resultado)) {
            ?>

                <option value="<?php echo $funcionario['id_funcionario']; ?>">
                    <?php echo $funcionario['nome']; ?>
                </option>
            
            <?php
            }
            ?>
        </select>

        <br><br>

        <button type="submit">Cadastrar Pedido</button>

    </form>

</div>

<br>


</body>
</html>
