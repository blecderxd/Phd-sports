<?php
    //conectando no banco de dados
    $dbHost = 'Localhost';
    $dbUsername = 'root';
    $dbPassword = '5245';
    $dbName = 'usuario';
    
    //link de conexao
    $conexao = new mysqli($dbHost,$dbUsername,$dbPassword,$dbName);

   // if($conexao->connect_errno)
   // {
   //     echo "Erro";
   //  }
  //  else
  //  {
  //       echo "Conexão efetuada com sucesso";
  //   }

?>