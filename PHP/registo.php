<?php
// Register page (fase 1): mostra o formulário mas ainda não grava nada na BD.

// Se o botão Save foi carregado, o formulário chega por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fase 3: aqui vai a validação e o INSERT na BD (com password_hash).
    // Por agora só seguimos a seta: Register page -> Login page
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Register page</h1>

    <!-- Formulário: envia para esta mesma página por POST -->
    <form method="post" action="registo.php">
        <p>
            <label for="username">Username</label><br>
            <input type="text" id="username" name="username">
        </p>
        <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password">
        </p>

        <button type="submit">Save</button>                 <!-- seta: Register page -> Login page -->
        <a class="botao" href="intro-guest.php">Cancel</a>  <!-- seta: Register page -> intro-guest -->
    </form>
</body>
</html>
