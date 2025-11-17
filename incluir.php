<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incluir Pessoa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            /*display: flex;*/
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 550px; /* Aumentei a largura do formulário */
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        p {
            font-size: 14px;
            margin-bottom: 10px;
        }
        .input-group {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .input-group p {
            width: 48%;
        }
        input[type="text"], input[type="password"], input[type="date"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-acao {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-acao:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
  <?php  include "includes/menu.php" ?>
    <div class="form-container">
        <h1>Incluir Pessoa</h1>
        <form action="" method='post'>
            <p>Nome: <input type="text" name="nome" maxlength="50"></p>
            <div class="input-group">
                <p>Endereço: <input type="text" name="endereço" maxlength="100"></p>
                <p>Bairro: <input type="text" name="bairro" maxlength="50"></p>
            </div>
            <div class="input-group">
                <p>Cidade: <input type="text" name="cidade" maxlength="50"></p>
                <p>UF: <input type="text" name="uf" maxlength="2"></p>
            </div>
            <div class="input-group">
                <p>Cep: <input type="text" name="cep" maxlength="9"></p>
                <p>Celular: <input type="text" name="celular" maxlength="15"></p>
            </div>
            <div class="input-group">
                <p>Email: <input type="text" name="email" maxlength="50"></p>
                <p>Cpf: <input type="text" name="cpf" maxlength="11"></p>
            </div>
            <p>Senha: <input type="password" name="senha" maxlength="20"></p>
            <p>Data de Nascimento: <input type="date" name="data_nascimento"></p>

            <!-- Botão para excluir -->
            <input type="submit" name="submit" class="btn-acao" value="Incluir">
        </form>
    </div>
</body>
</html>
<?php
    if (isset($_POST['submit'])) {

        include "includes/conexao.php" ;

        $nome = $_POST['nome'];
        $endereco = $_POST['endereco'];
        $bairro = $_POST['bairro'];
        $cidade = $_POST['cidade'];
        $uf = $_POST['uf'];
        $cep = $_POST['cep'];
        $celular = $_POST['celular'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $data_nascimento = $_POST['data_nascimento'];
       
       //Query para inserir dados
       $sql = "INSERT INTO pessoa (nome, endereco, bairro, cidade, uf, cep, celular, email, senha, data_nascimento)
       VALUES ('$nome', '$endereco', '$bairro', '$cidade', '$uf', '$cep', '$celular', '$email', '$senha', '$data_nascimento')";

        if (mysqli_query($conn, $sql)) {
          echo "Pessoa incluída com sucesso!";
        } else {
          echo "Erro ao incluir pessoa:" . mysqli_error($conn);
        } 
    }
?>