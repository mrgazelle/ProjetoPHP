<?php
// Delete confirmation pop-up: só para o perfil ADMIN. Pede confirmação e apaga com DELETE.
session_start();
// Se não houver sessão com o perfil 'admin', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Ligação à base de dados ($pdo)
require 'db.php';

// Botão Confirm: o formulário chega por POST com o ID num campo escondido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    $stmt = $pdo->prepare('delete from student where id_student = :id');
    $stmt->execute([':id' => $id]);

    // rowCount() diz quantas linhas foram apagadas: 0 quer dizer que o ID não existia
    if ($stmt->rowCount() === 0) {
        header('Location: painel-admin.php?id=' . urlencode($id));   // o painel mostra "not found"
        exit;
    }

    // seta: Confirms / DELETE in DB -> Admin panel page (com a mensagem "deleted")
    header('Location: painel-admin.php?deleted=' . urlencode($id));
    exit;
}

// Chegou pelo botão Delete student: o ID vem no endereço (eliminar.php?id=STU_2024000)
$id = $_GET['id'] ?? '';

// Confirma que o estudante existe antes de perguntar
$stmt = $pdo->prepare('select id_student from student where id_student = :id');
$stmt->execute([':id' => $id]);
$estudante = $stmt->fetch(PDO::FETCH_ASSOC);

// ID inválido: volta ao painel, que mostra o erro "not found"
if ($estudante === false) {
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
        <!-- seta: Confirms / DELETE in DB -> Admin panel page -->
        <button type="submit">Confirm</button>
    </form>
</body>
</html>
