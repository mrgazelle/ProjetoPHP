<?php
// Student list page: só para o perfil USER.
session_start();
// Se não houver sessão com o perfil 'user', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: index.php');
    exit;
}

// Carrega os estudantes de exemplo ($estudantes, $plataformas, $niveis)
require 'dados.php';

// Lê os filtros que vêm no endereço (GET). Se não vierem, ficam vazios.
$filtroId         = trim($_GET['id'] ?? '');
$filtroPlataforma = $_GET['platform'] ?? '';
$filtroHoras      = $_GET['hours'] ?? '';
$filtroNivel      = $_GET['level'] ?? '';

// Percorre os estudantes e guarda só os que passam em todos os filtros
$resultado = [];
foreach ($estudantes as $estudante) {
    // ID: o ID do estudante tem de conter o texto escrito (sem ligar a maiúsculas)
    if ($filtroId !== '' && stripos($estudante['id_student'], $filtroId) === false) {
        continue; // salta para o próximo estudante
    }
    // Plataforma: tem de ser igual à escolhida
    if ($filtroPlataforma !== '' && $estudante['primary_platform'] !== $filtroPlataforma) {
        continue;
    }
    // Horas: uso diário tem de ser pelo menos o valor escrito
    if ($filtroHoras !== '' && $estudante['daily_usage_hours'] < (float) $filtroHoras) {
        continue;
    }
    // Nível: tem de ser igual ao escolhido
    if ($filtroNivel !== '' && $estudante['academic_level'] !== $filtroNivel) {
        continue;
    }
    $resultado[] = $estudante;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student list page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student list page</h1>

    <!-- Filtros: enviam por GET para esta mesma página (seta: aplica filtros) -->
    <form method="get" action="lista.php">
        <label for="id">Student ID</label>
        <input type="text" id="id" name="id" value="<?= htmlspecialchars($filtroId) ?>">

        <label for="platform">Platform</label>
        <select id="platform" name="platform">
            <option value="">All</option>
            <?php foreach ($plataformas as $p): ?>
                <!-- "selected" mantém escolhida a opção que foi filtrada -->
                <option value="<?= htmlspecialchars($p) ?>" <?php if ($p === $filtroPlataforma) echo 'selected'; ?>>
                    <?= htmlspecialchars($p) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="hours">Min. daily hours</label>
        <input type="number" id="hours" name="hours" step="0.1" min="0" value="<?= htmlspecialchars($filtroHoras) ?>">

        <label for="level">Level</label>
        <select id="level" name="level">
            <option value="">All</option>
            <?php foreach ($niveis as $n): ?>
                <option value="<?= htmlspecialchars($n) ?>" <?php if ($n === $filtroNivel) echo 'selected'; ?>>
                    <?= htmlspecialchars($n) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Apply filters</button>
    </form>

    <!-- Lista de estudantes -->
    <?php if (count($resultado) === 0): ?>
        <p class="erro">No students found.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Student ID</th>
                <th>Age</th>
                <th>Level</th>
                <th>Platform</th>
                <th>Daily hours</th>
            </tr>
            <?php foreach ($resultado as $estudante): ?>
                <tr>
                    <!-- Clicar no ID abre os detalhes (seta: Student list page -> Student details page) -->
                    <td>
                        <a href="detalhes.php?id=<?= urlencode($estudante['id_student']) ?>">
                            <?= htmlspecialchars($estudante['id_student']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($estudante['age']) ?></td>
                    <td><?= htmlspecialchars($estudante['academic_level']) ?></td>
                    <td><?= htmlspecialchars($estudante['primary_platform']) ?></td>
                    <td><?= htmlspecialchars($estudante['daily_usage_hours']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <!-- seta: Student list page -> intro-user -->
    <a class="botao" href="intro-user.php">Back</a>
</body>
</html>
