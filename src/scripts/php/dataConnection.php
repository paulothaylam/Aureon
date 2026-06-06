<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
    $host = "localhost"; // Endereço do meu banco (localhost pq é do meu pc)
    $user = "root"; // Usuario do meu banco (usuario master)
    $password = "root"; // Senha do banco 
    $dbName = "aureon"; // Banco de dados

    try {
        // Testa a conexão do banco usando try
        // caso algum erro seja pego ele executa o comando abaixo (catch)
        $conn = new mysqli($host, $user, $password, $dbName);
        $conn->set_charset('utf8mb4');
        //echo "BANCO CONECTADO";
    } catch(Exception $e){
        // Mata o programa
        die("Erro de conexão: ".$e->getMessage());
    }
   
?>