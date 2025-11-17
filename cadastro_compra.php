<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $_SESSION['nome'] = $_POST['nome'];
  $_SESSION['email'] = $_POST['email'];
  $_SESSION['senha'] = $_POST['senha'];
  header("Location: cadastro2_compra.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastro</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(to right, #74ebd5, #acb6e5);
    }

    .cadastro-container {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      text-align: center;
      color: #16345f;
      margin-bottom: 15px;
      font-size: 35px;
    }

    label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      font-weight: 600;
      color: rgb(92, 83, 83);
    }

    input {
      width: 100%;
      padding: 12px;
      border: 1px solid #5a5f5f;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    input:focus {
      outline: none;
      border-color: #458fda;
      box-shadow: 0 0 0 3px rgba(116, 185, 255, 0.3);
    }

    .btn {
      width: 100%;
      padding: 12px;
      margin-top: 25px;
      background-color: #16345f;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 17px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #2337a8;
    }

    .link-container {
      text-align: center;
      margin-top: 20px;
      font-size: 15px;
    }

    a {
      color: #007BFF;
      text-decoration: none;
      font-weight: 500;
    }

    a:hover {
      text-decoration: underline;
    }

    .password-container {
      position: relative;
      display: flex;
      align-items: center;
    }

    .password-container input {
      padding-right: 40px; /* espaço pro olho */
    }

    .eye-icon {
      position: absolute;
      right: 10px;
      width: 22px;
      height: 22px;
      cursor: pointer;
      fill: #555;
      transition: fill 0.3s;
    }

    .eye-icon:hover {
      fill: #16345f;
    }

    @media (max-width: 480px) {
      .cadastro-container {
        max-width: 320px;
        padding: 15px 30px;
      }
      h1 { font-size: 28px; }
      input, .btn {
        font-size: 14px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="cadastro-container">
    <h1>Criar Conta</h1>
    <form id="cadastroForm" action="" method="post">
      <label for="nome">Nome completo:</label>
      <input type="text" id="nome" name="nome" required />

      <label for="email">E-mail:</label>
      <input type="email" id="email" name="email" required />

      <label for="senha">Senha:</label>
      <div class="password-container">
        <input type="password" id="senha" name="senha" required />
        
      </div>

      <label for="confirmar">Confirmar senha:</label>
      <div class="password-container">
        <input type="password" id="confirmar" name="confirmar" required />
      </div>

      <input type="submit" name="submit" value="Salvar" class="btn"/>
    </form>

    <div class="link-container">
      <p>Já tem uma conta? <a href="login.php">Entrar</a></p>
    </div>
  </div>

<script>
// Alterna entre mostrar/ocultar senha e muda o ícone
function toggleSenha(idCampo, icon) {
  const campo = document.getElementById(idCampo);
  const aberto = campo.type === "text";
  campo.type = aberto ? "password" : "text";
}

// Verifica se as senhas coincidem
document.querySelector('form').addEventListener('submit', function(event) {
  const senha = document.getElementById("senha").value;
  const confirmar = document.getElementById("confirmar").value;
  if (senha !== confirmar) {
    alert("As senhas não coincidem!");
    event.preventDefault();
  }
});
</script>
</body>
</html>
