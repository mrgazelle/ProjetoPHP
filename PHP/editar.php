<?php
// Edit student page (fase 1): mostra os dados editáveis mas ainda não grava nada.
session_start();
// Se não houver sessão com o perfil 'admin', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Carrega os estudantes de exemplo e as listas das caixas de escolha
require 'dados.php';

// Se o botão Save foi carregado, o formulário chega por POST (o ID vem num campo escondido)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    // Fase 2: aqui vai a validação e o UPDATE na BD.
    // Por agora só seguimos a seta: Save -> Student found page
    header('Location: painel-admin.php?id=' . urlencode($id));
    exit;
}

// Chegou pelo botão Edit data: o ID vem no endereço (editar.php?id=STU_2024000)
$id = $_GET['id'] ?? '';
$estudante = $estudantes[$id] ?? null;

// ID inválido: volta ao painel, que mostra o erro "not found"
if ($estudante === null) {
    header('Location: painel-admin.php?id=' . urlencode($id));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit student page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit student page</h1>

    <!-- Edit student data: envia por POST para esta mesma página -->
    <form method="post" action="editar.php">
        <!-- O ID não se edita: vai escondido para o Save saber qual é o estudante -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($estudante['id_student']) ?>">

        <table>
            <tr>
                <th>Student ID</th>
                <td><?= htmlspecialchars($estudante['id_student']) ?></td>
            </tr>
            <tr>
                <th><label for="age">Age</label></th>
                <td><input type="number" id="age" name="age" value="<?= htmlspecialchars($estudante['age']) ?>"></td>
            </tr>
            <tr>
                <th><label for="gender">Gender</label></th>
                <td>
                    <select id="gender" name="gender">
                        <?php foreach ($generos as $g): ?>
                            <!-- "selected" deixa escolhido o valor atual do estudante -->
                            <option <?php if ($g === $estudante['gender']) echo 'selected'; ?>><?= htmlspecialchars($g) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="academic_level">Academic level</label></th>
                <td>
                    <select id="academic_level" name="academic_level">
                        <?php foreach ($niveis as $n): ?>
                            <option <?php if ($n === $estudante['academic_level']) echo 'selected'; ?>><?= htmlspecialchars($n) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="primary_platform">Primary platform</label></th>
                <td>
                    <select id="primary_platform" name="primary_platform">
                        <?php foreach ($plataformas as $p): ?>
                            <option <?php if ($p === $estudante['primary_platform']) echo 'selected'; ?>><?= htmlspecialchars($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="device_type">Device type</label></th>
                <td>
                    <select id="device_type" name="device_type">
                        <?php foreach ($dispositivos as $d): ?>
                            <option <?php if ($d === $estudante['device_type']) echo 'selected'; ?>><?= htmlspecialchars($d) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="daily_usage_hours">Daily usage hours</label></th>
                <td><input type="number" step="0.1" id="daily_usage_hours" name="daily_usage_hours" value="<?= htmlspecialchars($estudante['daily_usage_hours']) ?>"></td>
            </tr>
            <tr>
                <th><label for="weekend_extra_hours">Weekend extra hours</label></th>
                <td><input type="number" step="0.1" id="weekend_extra_hours" name="weekend_extra_hours" value="<?= htmlspecialchars($estudante['weekend_extra_hours']) ?>"></td>
            </tr>
            <tr>
                <th><label for="sleep_duration_hours">Sleep duration hours</label></th>
                <td><input type="number" step="0.1" id="sleep_duration_hours" name="sleep_duration_hours" value="<?= htmlspecialchars($estudante['sleep_duration_hours']) ?>"></td>
            </tr>
            <tr>
                <th><label for="sleep_quality_score">Sleep quality (1-5)</label></th>
                <td><input type="number" id="sleep_quality_score" name="sleep_quality_score" value="<?= htmlspecialchars($estudante['sleep_quality_score']) ?>"></td>
            </tr>
            <tr>
                <th><label for="late_night_usage">Late night usage</label></th>
                <td>
                    <select id="late_night_usage" name="late_night_usage">
                        <option <?php if ($estudante['late_night_usage'] === 'Yes') echo 'selected'; ?>>Yes</option>
                        <option <?php if ($estudante['late_night_usage'] === 'No') echo 'selected'; ?>>No</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="social_comparison">Social comparison</label></th>
                <td>
                    <select id="social_comparison" name="social_comparison">
                        <?php foreach ($comparacoes as $c): ?>
                            <option <?php if ($c === $estudante['social_comparison']) echo 'selected'; ?>><?= htmlspecialchars($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="perceived_stress_score">Perceived stress (0-40)</label></th>
                <td><input type="number" id="perceived_stress_score" name="perceived_stress_score" value="<?= htmlspecialchars($estudante['perceived_stress_score']) ?>"></td>
            </tr>
            <tr>
                <th><label for="mental_health_index">Mental health index</label></th>
                <td><input type="number" step="0.01" id="mental_health_index" name="mental_health_index" value="<?= htmlspecialchars($estudante['mental_health_index']) ?>"></td>
            </tr>
            <tr>
                <th><label for="academic_performance">Academic performance (GPA)</label></th>
                <td><input type="number" step="0.01" id="academic_performance" name="academic_performance" value="<?= htmlspecialchars($estudante['academic_performance']) ?>"></td>
            </tr>
            <tr>
                <th><label for="overall_impact">Overall impact</label></th>
                <td>
                    <select id="overall_impact" name="overall_impact">
                        <?php foreach ($impactos as $i): ?>
                            <option <?php if ($i === $estudante['overall_impact']) echo 'selected'; ?>><?= htmlspecialchars($i) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </table>

        <button type="submit">Save</button>  <!-- seta: Edit student page -> Student found page (UPDATE na fase 2) -->
        <!-- seta: Cancel -> Student found page -->
        <a class="botao" href="painel-admin.php?id=<?= urlencode($estudante['id_student']) ?>">Cancel</a>
    </form>
</body>
</html>
