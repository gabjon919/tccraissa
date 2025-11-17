<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Completar Cadastro</title>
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
      min-height: 100vh;
      background: linear-gradient(to right, #74ebd5, #acb6e5);
      padding: 20px;
    }

    .cadastro-container {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 600px;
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
      font-size: 30px;
    }

    label {
      display: block;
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

    /* grid para campos lado a lado */
    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }

    .btn {
      width: 100%;
      padding: 14px;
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

    @media (max-width: 600px) {
      .grid-2 {
        grid-template-columns: 1fr;
      }
      h1 { font-size: 24px; }
      input, .btn { font-size: 14px; padding: 10px; }
    }
  </style>
</head>
<body>
  <div class="cadastro-container">
    <h1>Completar Cadastro</h1>
    <form id="cadastroExtraForm" action='' method='post'>
      <label for="idDispositivo">ID do Dispositivo:</label>
      <input type="text" id="idDispositivo" name="id_dispositivo" required />

      <label for="telefone">Telefone:</label>
      <input type="tel" id="telefone" name="telefone" required />

      <div class="grid-2">
        <div>
          <label for="rua">Rua:</label>
          <input type="text" id="rua" name="rua" required />
        </div>
        <div>
          <label for="numero">Número:</label>
          <input type="text" id="numero" name="numero" required />
        </div>
      </div>

      <label for="bairro">Bairro:</label>
      <input type="text" id="bairro" name="bairro" required />

      <div class="grid-2">
        <div>
          <label for="cidade">Cidade:</label>
          <input type="text" id="cidade" name="cidade" required />
        </div>
        <div>
          <label for="cep">CEP:</label>
          <input type="text" id="cep" name="cep" required />
        </div>
        <div>
          <label for="uf">UF:</label>
          <input type="text" id="uf" name="uf" required />
        </div>
      </div>
     
      <input type="submit" class="btn" name='submit' value="Atualizar" />
    </form>
  </div>


</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit'])) { 
        include "includes/config.php" ;
        $nome = $_SESSION['nome'];
        $email = $_SESSION['email'];
        $senha = $_SESSION['senha'];

        //hash da senha
        $hash = password_hash($senha, PASSWORD_DEFAULT);

        $cep = $_POST['cep'];
        $uf = $_POST['uf'];
        $bairro = $_POST['bairro'];
        $cidade = $_POST['cidade'];
        $rua = $_POST['rua'];
        $numero = $_POST['numero'];
        $id_dispositivo = $_POST['id_dispositivo'];
      
       //Query para inserir dados
       $sql = "INSERT INTO usuario (email, nome, senha, cep, uf, bairro, cidade, rua, numero, id_dispositivo)
       VALUES ('$email', '$nome', '$hash', '$cep', '$uf', '$bairro', '$cidade', '$rua', '$numero', '$id_dispositivo')";
      
      $result = mysqli_query($conexao, $sql);
    if ($result) {
          header("Location: sistema2_web.html");
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conexao);
    }

    }
}
?>

