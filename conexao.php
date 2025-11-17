<?php
    $host = 'localhost';
    $dbname = 'sistema_pwi';
    $username = 'root';
    $password = '';

    // Conexão com o banco de dados
      $conn = mysqli_connect($host, $username, $password, $dbname);

    // Verifica se houve erro na conexão
    if (!$conn) {
        die("Erro na conexão: " . mysqli_connect_error());
    }
?>
