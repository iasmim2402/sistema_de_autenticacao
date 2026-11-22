<?php
include 'conecta.php';

$erro = '';

// Verifica se o formulário de login foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = $_POST['email_usuario'];
    $senha_usuario = $_POST['senha_usuario'];

    // Query de verificação usando os nomes exatos das colunas do banco (email, senha)
    $sql = "SELECT * FROM usuarios WHERE email = :email_usuario AND senha = :senha_usuario";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email_usuario', $email_usuario);
    $stmt->bindParam(':senha_usuario', $senha_usuario);

    try {
        $stmt->execute();
        $usuario = $stmt->fetch();

        if ($usuario) {
            // Salva os dados da tabela (id, email) na sessão e redireciona
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['email_usuario'] = $usuario['email'];
            header('Location: inicio.php');
            exit;
        } else {
            $erro = "E-mail ou senha inválidos!";
        }
    } catch (PDOException $e) {
        $erro = "Erro ao consultar o banco: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>

<body>
    <div class="container d-flex flex-column justify-content-center align-items-center vh-100">
        <form method="POST" action="" class="w-100" style="max-width: 400px;">
            <div class="d-flex justify-content-center mb-4">
                <img src="https://placehold.co" alt="Logo" class="img-fluid mb-4">
            </div>
            <h1 class="h3 mb-3 fw-normal text-center">Login</h1>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger text-center"><?php echo $erro; ?></div>
            <?php endif; ?>

            <div class="form-floating mb-3">
                <input type="email" name="email_usuario" class="form-control" placeholder="E-mail de usuário" required>
                <label>E-mail de usuário</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" name="senha_usuario" class="form-control" placeholder="Senha" required>
                <label>Senha</label>
            </div>
            <button class="w-100 btn btn-lg btn-primary" type="submit">Entrar</button>
            <a class="w-100 btn btn-lg btn-secondary mt-3" href="cadastro.php">Cadastrar-se</a>
        </form>
    </div>
</body>

</html>
