<?php

class Conexao {
    private static $instancia;

    private function __construct() {}

    public static function getConexao() {
        if (!isset(self::$instancia)) {
            try {
                $host = 'localhost';
                $port = '3306'; 
                $db   = 'bd_distribuidora';
                $user = 'root';
                $pass = '';

                self::$instancia = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
                self::$instancia->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                echo "Erro de conexão: " . $e->getMessage();
            }
        }

        return self::$instancia;
    }
}

?>