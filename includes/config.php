<?php
    /*Faz conexão com o banco de dados
    $dbHost = 'localhost'; // também corrija para "localhost" com letra minúscula
    $dbUsername = 'root';
    $dbPassword = '';
    $dbName = 'gas_safe';

    $conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

    // Verifica se houve erro na conexão
    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }*/
    $host = 'localhost:3307';
    $dbname = 'gas_safe';
    $username = 'root';
    $password = '';

    // Conexão com o banco de dados
      $conexao = mysqli_connect($host, $username, $password, $dbname);

    // Verifica se houve erro na conexão
    if (!$conexao) {
        die("Erro na conexão: " . mysqli_connect_error());
    }
?>
