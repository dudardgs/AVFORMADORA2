<?php
require_once 'Conexao.php';

$conn = Conexao::getConexao();

if ($conn) {
    echo "Conexão bem-sucedida!";
} else {
    echo "Falha na conexão!";
}
?>