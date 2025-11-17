<?php
$erro_msg=null;

if(isset($_POST['conectar']))
{
    ini_set	('display_errors',1);
    ini_set('display_startup_errors',1);
    error_reporting(E_ALL); // remover depois de efetuar todos os testes
	// Inicia uma nova sessão
	session_start();
	// Abre a conexão com Banco de Dados
	require_once 'includes\config.php';

	// Verifica se o email ou a senha estão em branco 
	if(empty($_POST['email']) || empty($_POST['senha'])) {
		// Se estiver, irá voltar para pedir a email/senha novamente
		header('Location: login.php');
		exit();
	}
	// 
	$email = mysqli_real_escape_string($conexao, $_POST['email']);
	$senha = $_POST['senha'];	
	// Faz a consulta no banco de dados e verifica se o email e senha conferi
	$query = "select * from usuario where email = '{$email}'";
	//executa a consulta 
	$result = mysqli_query($conexao, $query);

	if(mysqli_num_rows($result) == 1) {
        $consulta = mysqli_fetch_assoc($result);
                    echo "Teve uma consulta válida".$senha;

        //if (password_verify($senha, $consulta['senha'])){
            // Salva os dados encontrados na sessão
            echo "Teve uma consulta válida";

            $_SESSION['usuarionivel'] =1;//$consulta['nivel'];
            $_SESSION['email'] = $email;
            $_SESSION['senha'] = $consulta['senha'];
		    header('Location: sistema2_web.html');
		    exit();
      //  }
		
	}

    $_SESSION['erro_msg']="Usuário ou senha inválido!";
	$erro_msg =$_SESSION['erro_msg'];
	//Limpa o vetor erro
	unset($_SESSION['erro_msg']);
}

?>