
  <style>
    /* Estilização do menu*/
    nav{
        background-color: #007BFF; /*Fundo Azul */
        padding: 10px 0; /*Espaçamento interno */
    }

    nav ul {
      list-style-type: none; /*Remove os marcadores da lista */
      margin: 0;
      padding: 0;
      display: flex; /* Transforma a lista em um layout horizontal */
      justify-content: center; /* Centraliza os itens do meu */
    }

    nav ul li{
     margin: 0 15px; /*Espaçamento entre os itenbs do meu */
    } 

    nav ul li a {
      color: white; /* Fonte branca */
      text-decoration: none; /* Remove o sumblinhado dos links */
      font-weight: bold; /* Texto em negrito */
      font-family: Arial, sans-serif; /* Fonte */
      padding: 10px 15px;  /* Expaçamento interno dos links */
      display: block; /*Transforma o link em um bloco */
    }
    nav ul li a:hover {
        background-color: #0056b3; /* Cor de fundo ao passar o mouse */
      border-radius: 5px; /*Bordas arredondadas */
    }
  </style>

  <nav>
      <ul>
          <li><a href="index.php">Menu Principal</a><li>
          <li><a href="incluir.php">Incluir Pessoa</a><li>
          <li><a href="alterar.php">Alterar Pessoa</a><li>
          <li><a href="consultar.php">Consultar Pessoa</a><li>
          <li><a href="excluir.php">Excluir Pessoa</a><li>
          <li><a href="excluir.php">Sair</a><li>
     </ul>
  </nav>

