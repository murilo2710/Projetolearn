<?php
session_start();
require_once 'conecta_db.php'; // seu arquivo de conexão PDO

// =============================
// CLASSE SUPORTE
// =============================
class Suporte {
    private $id;
    private $email;

    public function __construct($id, $email) {
        $this->id = $id;
        $this->email = $email;
    }

    public function getId() { return $this->id; }
    public function getEmail() { return $this->email; }
}

// =============================
// DAO SUPORTE
// =============================
class SuporteDAO {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function autenticar($email, $senha) {
        // Consulta usando SHA2 no SQL
        $sql = "SELECT id, email FROM suporte WHERE email = :email AND senha = SHA2(:senha, 256) LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':senha', $senha);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            return new Suporte($user['id'], $user['email']);
        }
        return null;
    }
}

// =============================
// LOGIN SUPORTE
// =============================
try {
    $pdo = new PDO("mysql:host=localhost;dbname=learnhub_ep", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $suporteDAO = new SuporteDAO($pdo);
    $suporte = $suporteDAO->autenticar($email, $senha);

    if ($suporte) {
        $_SESSION['suporte_id'] = $suporte->getId();
        $_SESSION['suporte_email'] = $suporte->getEmail();

        header("Location: home_suporte.php");
        exit;
    } else {
        $erro = "E-mail ou senha inválidos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>Login Suporte | LearnHub</title>
  <meta charset="utf-8">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<a href="login.php" class="btn btn-secondary btn-sm btn-back">&larr; Voltar</a>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card p-4 w-100" style="max-width: 500px;">
    <h2 class="mb-3 text-center">Login do Suporte</h2>
    <p class="text-center">Digite suas credenciais de suporte:</p>

    <?php if ($erro): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="email" name="email" class="form-control mb-3" placeholder="E-mail do suporte" required>
      <input type="password" name="senha" class="form-control mb-3" placeholder="Senha" required>
      <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>
  </div>
</div>

</body>
</html>
