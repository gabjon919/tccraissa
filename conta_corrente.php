<?php include 'includes/conexao.php';?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>conta_corrente</title>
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
            background: rgb(247, 241, 241);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 40px;
        }
        label {
            display: block;
            margin: 10px 0 10px;
            font-weight: bold;
            color: #333;
        }
        .form-container h1 {
            text-align:center;
            margin-botton: 20px;
        }
        .form-container label {
            text-align:block;
            margin-top: 10px;
        }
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
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
        }
        #salvar{
        background-color: #00FF00;
        }
        #cancelar{
        background-color:#FF0000;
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
        select#idpessoaConta { width: 100%;
            max-width: 400px; 
            padding: 10px 15px;
            font-size: 16px; 
            border: 1px 
            solid #ccc; border-radius: 8px;
            background-color: #f9f9f9;
            color: #333;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            appearance: none; -webkit-appearance: none; -moz-appearance: none; 
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg width='10' height='5' viewBox='0 0 10 5' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%23666' d='M0 0l5 5 5-5z'/%3E%3C/svg%3E"); 
            background-repeat: no-repeat;
            background-position: right 10px center; 
            background-size: 10px 5px; 
         }   
         
    </style>
</head>
<body>

    <div class="login-container">
        <h1>Conta Corrente</h1>
        <form action="conta_corrente_salvar.php" method="post">
            <label for="cliente">Cliente:</label>
           <select id='idpessoaConta' name='idpessoaConta'>
                <option value= ''>Selecione o cliente</option>
            <?php
            $sql="select idpessoa, nome FROM pessoa";
            $result=$conn->query($sql);
            while($row=$result->fetch_assoc()){
            echo"<option value='" .$row['idpessoa']."'>".$row['nome']."</option>";
             }
             ?>
            </select>
            
            <label for="cpf">cpf:</label>
            <input type="text" id="cpf" name="cpf" required size="54" style="height: 40px;">

            <label for="data_criacao">Data da criação:</label>
            <input type="date" id="data_criacao" name="data_criacao" required style="height: 40px; width: 360px; font-size: 16px;">

            <label for="numero_conta">Numero da Conta:</label>
            <input type="text" id="numero_conta" name="numero_conta" required size="54" style="height: 40px;">

            <label for="tipo_conta">Tipo Conta:</label>
            <select id="tipo_conta" name="tipo_conta" style="height: 40px; width: 360px; font-size: 20px;">
            <option value="0">Conta Poupança</option>
            <option value="1">Conta Corrente</option>
            <option value="2">Conta Investimento</option>
            </select>   

            <input type="submit" name="submit" class="btn" id="salvar" value="salvar">

            <input type="submit" name="submit" class="btn" id="cancelar" value="cancelar">


        </form>
    </div>

</body>
</html>
