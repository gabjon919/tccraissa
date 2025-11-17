<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit'])) { 
        include "includes/config.php" ;
      

        $id_dispositivo = $_POST['id_dispositivo'];
        $rede = $_POST['rede'];
        $senha = $_POST['senha'];
         //hash da senha
        $hash = password_hash($senha, PASSWORD_DEFAULT);
      
       //Query para inserir dados
       $sql = "INSERT INTO configurar (id_dispositivo, rede, senha)
       VALUES ('$id_dispositivo', '$rede', '$hash')";
      
      $result = mysqli_query($conexao, $sql);
    if ($result) {
          header("Location: sistema2_web.html");
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conexao);
    }

    }
}
?>



<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Configurar Gás-Safe</title>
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

    .configurar-container {
      background-color: #ffffff;
      padding: 35px 40px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 460px; /* ← Aumentado para caber melhor o título */
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      text-align: center;
      color: #16345f;
      margin-bottom: 20px;
      font-size: 36px;
      font-family: 'Poppins', sans-serif;
      white-space: nowrap; /* Impede quebra de linha no título */
    }

    label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      font-weight: 600;
      color: #444;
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

    .password-container {
      position: relative;
    }

    .password-container svg {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      width: 20px;
      height: 20px;
      cursor: pointer;
      fill: #555;
    }
  </style>
</head>
<body>

  <div class="configurar-container">
    <h1>Configurar Gás-Safe</h1>
    
   <form id="configurarForm" action='' method='post'>
      <!-- Campo para ID do Dispositivo -->
      <label for="id_dispositivo">ID do Dispositivo:</label>
      <input type="text" id="id_dispositivo" name="id_dispositivo"  required>

      <!-- Campo para Rede Wi-Fi -->
      <label for="rede">Rede Wi-Fi:</label>
      <input type="text" id="rede" name="rede" required>

      <!-- Campo para Senha -->
      <label for="senha">Senha Wi-Fi:</label>
      <div class="password-container">
        <input type="password" id="senha" name="senha"  required>
        <svg onclick="toggleSenha()" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/>
        </svg>  
      </div>
      
      <input type="submit" name="submit" class="btn" value="Entrar">
    </form>
  </div>
<!--
  <script>
    // Alternar visibilidade da senha
    function toggleSenha() {
      const senha = document.getElementById("senha");
      senha.type = senha.type === "password" ? "text" : "password";
    }

    // Redirecionamento ao enviar formulário
    document.getElementById("configurarForm").addEventListener("submit", function(e) {
      e.preventDefault(); 
      window.location.href = "sistema2_web.html"; 
    });
  </script>
  -->
</body>
</html>
