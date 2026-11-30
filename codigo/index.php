<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login da pizzaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
 <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Pizzaria Bom Sabor</h1>
    <br>
    <section>
        <div>
            <form action="verificar_login.php" method="post" value = "<?php echo isset($_GET['email']) ? $_GET['email'] : ''; ?>">
                E-mail: <br>
                <input type="text" name="email"> <br>
                Senha: <br>
                <input type="password" name="senha" id = "senha"> 

                <button type="button" onclick = "mostrarsenha()">mostrar</button> <br>
                <script>
                function mostrarsenha() {
                    var senha = document.getElementById("senha")
                        if (senha.type == "password") {senha.type = "text";}
                        else {
                            senha.type = "password";
                        }
                    }
                </script>

                <input type="submit" value="Logar">
            </form>
        </div>
    </section>
</body>
</html>