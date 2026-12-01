<?php
session_start();

if (!isset($_SESSION['funcao']) || $_SESSION['funcao'] != 1) {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caixa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
 <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Area do Garçon</h1>
    <br>
    <a href="listar_pedido.php">listar pedidos</a>
    <br> <br>
    <a href="form_pedido.php">Cadastro de pedidos</a>
    <br> <br>
    <a href="index.php">voltar</a>
</body>
</html>