<?php
// Delete confirmation pop-up (fase 1): pede confirmação mas ainda não apaga nada.
session_start();
// Se não houver sessão com o perfil 'admin', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Carrega os estudantes de exemplo ($estudantes)
require 'dados.php';

// Se o botão Confirm foi carregado, o formulário chega por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fase 2: aqui vai o DELETE na BD (com o ID que vem em $_POST['id']).
    // Por agora só seguimos a seta: Confirm -> Admin panel page
    header('Location: painel-admin.php');
    exit;
}

// Chegou pelo botão Delete student: o ID vem no endereço (eliminar.php?id=STU_2024000)
$id = $_GET['id'] ?? '';

// ID inválido: volta ao painel, que mostra o erro "not found"
if (!isset($estudantes[$id])) {
    header('Location: painel-admin.php?id=' . urlencode($id));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete confirmation pop-up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Delete confirmation pop-up</h1>

    <p>Delete this student? <strong><?= htmlspecialchars($id) ?></strong></p>

    <!-- Confirm envia por POST (apagar é uma ação, não só ver uma página) -->
    <form method="post" action="eliminar.php">
        <!-- O ID vai escondido para o Confirm saber qual é o estudante -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <!-- seta: Cancel -> Student found page -->
        <a class="botao" href="painel-admin.php?id=<?= urlencode($id) ?>">Cancel</a>
        <!-- seta: Confirm -> Admin panel page (DELETE na fase 2) -->
        <button type="submit">Confirm</button>
    </form>
</body>
</html>
