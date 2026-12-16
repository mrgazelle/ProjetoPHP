<?php
// Admin panel page + Student found page: só para o perfil ADMIN. Pesquisa na base de dados.
// A mesma página tem dois estados:
//  - sem ID ou ID não encontrado -> Admin panel page (campo Student ID, Search, Back)
//  - ID encontrado               -> também mostra a Student found page (dados, Edit data, Delete student)
session_start();
// Se não houver sessão com o perfil 'admin', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Ligação à base de dados ($pdo)
require 'db.php';

// O ID vem do formulário de pesquisa (GET): painel-admin.php?id=STU_2024000
$id = trim($_GET['id'] ?? '');

// Depois de eliminar, o eliminar.php volta aqui com ?deleted=STU_... para mostrar a mensagem
$eliminado = $_GET['deleted'] ?? '';

$estudante = false;  // estudante encontrado (fica false se não houver)
$erro = '';          // mensagem de erro (fica vazia se não houver)

// Só procura se foi escrito um ID
if ($id !== '') {
    // Procura o estudante pelo ID: o ler-estudante.php usa $pdo e $id e deixa $estudante (ou false)
    require 'ler-estudante.php';   // seta: ID existe -> $estudante tem os dados

    if ($estudante === false) {
        $erro = 'Student ID not found: ' . $id;   // seta: ID não existe -> mostra erro
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin panel page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Admin panel page</h1>

    <?php if ($eliminado !== ''): ?>
        <p>Student <?= htmlspecialchars($eliminado) ?> deleted.</p>
    <?php endif; ?>

    <!-- Pesquisa: envia o ID por GET para esta mesma página -->
    <form method="get" action="painel-admin.php">
        <label for="id">Student ID</label>
        <input type="text" id="id" name="id" value="<?= htmlspecialchars($id) ?>" placeholder="STU_2024000">
        <button type="submit">Search</button>
    </form>

    <!-- seta: Admin panel page -> intro-admin -->
    <a class="botao" href="intro-admin.php">Back</a>

    <?php if ($erro !== ''): ?>
        <p class="erro"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($estudante !== false): ?>
        <!-- Student found page. "?? '—'" mostra um traço quando o valor é NULL (em falta) -->
        <h2>Student found page</h2>
        <table>
            <tr><th>Student ID</th>             <td><?= htmlspecialchars($estudante['id_student']) ?></td></tr>
            <tr><th>Age</th>                    <td><?= htmlspecialchars($estudante['age'] ?? '—') ?></td></tr>
            <tr><th>Gender</th>                 <td><?= htmlspecialchars($estudante['gender']) ?></td></tr>
            <tr><th>Academic level</th>         <td><?= htmlspecialchars($estudante['academic_level']) ?></td></tr>
            <tr><th>Primary platform</th>       <td><?= htmlspecialchars($estudante['primary_platform']) ?></td></tr>
            <tr><th>Device type</th>            <td><?= htmlspecialchars($estudante['device_type']) ?></td></tr>
            <tr><th>Daily usage hours</th>      <td><?= htmlspecialchars($estudante['daily_usage_hours'] ?? '—') ?></td></tr>
            <tr><th>Weekend extra hours</th>    <td><?= htmlspecialchars($estudante['weekend_extra_hours'] ?? '—') ?></td></tr>
            <tr><th>Sleep duration hours</th>   <td><?= htmlspecialchars($estudante['sleep_duration_hours'] ?? '—') ?></td></tr>
            <tr><th>Sleep quality (1-5)</th>    <td><?= htmlspecialchars($estudante['sleep_quality_score'] ?? '—') ?></td></tr>
            <tr><th>Late night usage</th>       <td><?= htmlspecialchars($estudante['late_night_usage']) ?></td></tr>
            <tr><th>Social comparison</th>      <td><?= htmlspecialchars($estudante['social_comparison']) ?></td></tr>
            <tr><th>Perceived stress (0-40)</th><td><?= htmlspecialchars($estudante['perceived_stress_score'] ?? '—') ?></td></tr>
            <tr><th>Mental health index</th>    <td><?= htmlspecialchars($estudante['mental_health_index'] ?? '—') ?></td></tr>
            <tr><th>Academic performance (GPA)</th><td><?= htmlspecialchars($estudante['academic_performance'] ?? '—') ?></td></tr>
            <tr><th>Overall impact</th>         <td><?= htmlspecialchars($estudante['overall_impact']) ?></td></tr>
        </table>

        <!-- Botões da Student found page: levam o ID no endereço -->
        <a class="botao" href="editar.php?id=<?= urlencode($estudante['id_student']) ?>">Edit data</a>          <!-- seta: -> Edit student page -->
        <a class="botao" href="eliminar.php?id=<?= urlencode($estudante['id_student']) ?>">Delete student</a>   <!-- seta: -> Delete confirmation pop-up -->
    <?php endif; ?>
</body>
</html>
