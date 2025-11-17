<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idpessoa = $_POST['idpessoaConta'];
    if (isset($_POST['submit']) && $_POST ['submit']=='salvar') { //Corrigido: comparação (==) em vez de atribuição (=)

        $data_criacao=$_POST['data_criacao'];
        $numero_conta=$_POST['numero_conta'];
        $tipo_conta  = $_POST['tipo_conta'];
        if (!empty($idpessoa)) {
            //Conexão com o banco de dados
            include 'includes/conexao.php';
            //Verifique a conexão
            if ($conn->connect_error) {
                die("Conexão falhou: " . $conn->connect_error);
            }
            // Dados a serem inseridos na tabela conta_corrente
            $sql = "INSERT INTO conta_corrente (idpessoa, data_criacao, numero_conta, tipo_conta) VALUES (?, ?, ?, ?)"; //
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                die("Erro na preparação da consulta: " . $conn->error);
            }
            $stmt->bind_param("ssss", $idpessoa, $data_criacao, $numero_conta, $tipo_conta);
            //Executa o SQL e inserção de um novo registro na tabela conta_corrente
            if ($stmt->execute()) {
                header('Location: conta_corrente.php');
            } else {
                echo "Erro ao realizar o cadastro: " . $stmt->error; 
            }
            $stmt->close();
            $conn->close();
        } else {
            header('Location: conta_corrente.php');
        }
    }
 }
?> 