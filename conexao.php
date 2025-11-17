<?php

class Database {
    // Note: MySQLi não aceita a porta diretamente no host como PDO
    private $host = "localhost";
    private $port = "3306"; // Adicionamos a porta separada
    private $dbname = "catalogo_joias";
    private $username = "root";
    private $password = "";
    
    private static $instance = null;
    private $conn; // Vai armazenar o objeto mysqli

    private function __construct() {
        // Conexão usando MySQLi Orientado a Objetos
        $this->conn = new mysqli(
            $this->host, 
            $this->username, 
            $this->password, 
            $this->dbname, 
            $this->port // Passa a porta
        );

        // Verifica se houve erro na conexão
        if ($this->conn->connect_error) {
            // Se houver erro, exibe e encerra
            die("Erro na conexão MySQLi: " . $this->conn->connect_error);
        }
        
        // Define o charset para garantir que acentos e caracteres especiais funcionem
        $this->conn->set_charset("utf8mb4");
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // O método getConnection() agora retorna um objeto mysqli
    public function getConnection() {
        return $this->conn;
    }
}
