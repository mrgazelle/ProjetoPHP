<?php
// Login page (fase 1): sem login real, só 3 botões que simulam os perfis.

// Se um dos botões USER ou ADMIN foi carregado, o formulário chega por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';

    if ($role === 'user') {
        session_start();                 // só USER e ADMIN iniciam sessão
        $_SESSION['role'] = 'user';      // guarda o perfil na sessão
        header('Location: intro-user.php');
        exit;
    }

    if ($role === 'admin') {
        session_start();
        $_SESSION['role'] = 'admin';
        header('Location: intro-admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login page</h1>
    <p>Phase 1: choose a profile (no password yet).</p>

    <!-- GUEST: link simples, não inicia sessão -->
    <a class="botao" href="intro-guest.php">GUEST</a>

    <!-- USER e ADMIN: enviam o perfil por POST para esta mesma página -->
    <form method="post" action="index.php" style="display: inline;">
        <button type="submit" name="role" value="user">USER</button>
        <button type="submit" name="role" value="admin">ADMIN</button>
    </form>
</body>
</html>
