<?php
// Student details page: só para o perfil USER. Lê um estudante da base de dados.
session_start();
// Se não houver sessão com o perfil 'user', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: index.php');
    exit;
}

// Ligação à base de dados ($pdo)
require 'db.php';

// O ID vem no endereço: detalhes.php?id=STU_2024000
$id = $_GET['id'] ?? '';

// Procura o estudante pelo ID: o ler-estudante.php usa $pdo e $id e deixa $estudante (ou false)
require 'ler-estudante.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student details page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student details page</h1>

    <?php if ($estudante === false): ?>
        <!-- ID inválido (por exemplo escrito à mão no endereço) -->
        <p class="erro">Student not found.</p>
    <?php else: ?>
        <!-- Student data: uma linha por campo. "?? '—'" mostra um traço quando o valor é NULL (em falta) -->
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
    <?php endif; ?>

    <!-- seta: Student details page -> Student list page -->
    <a class="botao" href="lista.php">Back</a>
</body>
</html>
