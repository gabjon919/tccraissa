<?php
session_start();
//se o formulario for enviado via POST
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    //verifica se o campos foram preechidos
    if(!empty($_POST['email']) && !empty ($_POST['senha'])){
        //credenciais fixas para o teste(o ideal e verificar em um banco de dados)
        $email_correto = "jean@yahoo.com.br";
        $senha_correta = "123";

        //confere as credenciais estao corretas
        if ($_POST['email'] === $email_correto && $_POST['senha'] === $senha_correta){
            //armazena os dados na sessao
            $_SESSION['email'] = $_POST['email'];
            $_SESSION['senha'] = $_POST['senha'];

            //redireciona para a pagina principal
            header('location: index.php');
            exit();
        }else{
            //se o login for invalido ,exibe mensagem de erro e r4edireciona  para login.php
            $_SESSION['erro_msg'] = "Preencha todos os campos!";
            header('location: login.php');
            exit();
        }
    } else{
        //se algum campo estiver vazio
        $_SESSION['erro_msg'] = "preencha todos os campos!";
        header('location: login.php');
        exit();     
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
        }
        .login-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .link-container {
            text-align: center;
            margin-top: 15px;
        }
        a {
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .forgot-password {
           margin-top: 10px;
           text-align: right;
        }

        .forgot-password a {
             color: #0b3d91;  /* tom azul do Gás-Safe */
             text-decoration: none;
             font-size: 14px;
        }

        .forgot-password a:hover {
             text-decoration: underline;
        }

    </style>
</head>
<body>

    <div class="login-container">
        <h1>Login</h1>
        <form action="login.php" method="post">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        <div class="forgot-password">
           <a href="recuperar_senha.html">Esqueceu sua senha?</a>
        </div>
            <input type="submit" class="btn" value="Entrar">
        </form>
    </div>

</body>
</html>
