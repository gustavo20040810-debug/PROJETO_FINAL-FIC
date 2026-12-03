<?php
// config/conexao.php
// Conexão com o MySQL usando PDO. Altere usuário/senha se o seu XAMPP for diferente.

$host    = 'localhost';
$banco   = 'fic_churrasco';
$usuario = 'root';
$senha   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erros viram exceções
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch() devolve array associativo
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statements de verdade
        ]
    );
} catch (PDOException $erro) {
    die('Não foi possível conectar ao banco. Importe o arquivo sql/banco.sql e confira config/conexao.php.');
}
