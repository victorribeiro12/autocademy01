<?php
// Inicia a sessão
session_start();

// Dados de conexão (substitua pelos seus)
$host = 'localhost';
$dbname = 'autocademy';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username']; 
    $password = $_POST['password'];

    // Prepara a consulta para evitar SQL Injection
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM usuarios WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verifica se o usuário existe e se a senha está correta
    if ($user && password_verify($password, $user['password_hash'])) {
        // Senha correta! Inicia sessão e redireciona
        $_SESSION['loggedin'] = true;
        $_SESSION['userid'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        // Redireciona para a página restrita usando header()
        header("Location: dashboard.php");
        exit;
    } else {
        // Usuário ou senha inválidos, redireciona de volta para o login
        header("Location: login.html?error=1");
        exit;
    }
}
?>
