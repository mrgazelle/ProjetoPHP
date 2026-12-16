<?php
// Edit student page: só para o perfil ADMIN. Mostra os dados editáveis e grava com UPDATE.
session_start();
// Se não houver sessão com o perfil 'admin', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Ligação à base de dados ($pdo)
require 'db.php';

// 1) O ID vem no endereço (botão Edit data) ou num campo escondido (botão Save, por POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
} else {
    $id = $_GET['id'] ?? '';
}

// 2) Ler o estudante tal como está na tabela (com os números das tabelas auxiliares, não os nomes)
$stmt = $pdo->prepare('select * from student where id_student = :id');
$stmt->execute([':id' => $id]);
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

// ID inválido: volta ao painel, que mostra o erro "not found"
if ($dados === false) {
    header('Location: painel-admin.php?id=' . urlencode($id));
    exit;
}

// 3) Opções das caixas de escolha, lidas das 6 tabelas auxiliares
$generos      = $pdo->query('select id_gender, name_gender from gender order by id_gender')->fetchAll(PDO::FETCH_ASSOC);
$niveis       = $pdo->query('select id_academic_level, name_academic_level from academic_level order by id_academic_level')->fetchAll(PDO::FETCH_ASSOC);
$plataformas  = $pdo->query('select id_primary_platform, name_primary_platform from primary_platform order by name_primary_platform')->fetchAll(PDO::FETCH_ASSOC);
$dispositivos = $pdo->query('select id_device_type, name_device_type from device_type order by id_device_type')->fetchAll(PDO::FETCH_ASSOC);
$comparacoes  = $pdo->query('select id_social_comparison_frequency, name_social_comparison_frequency from social_comparison_frequency order by id_social_comparison_frequency')->fetchAll(PDO::FETCH_ASSOC);
$impactos     = $pdo->query('select id_overall_impact, name_overall_impact from overall_impact order by id_overall_impact')->fetchAll(PDO::FETCH_ASSOC);

$erros = [];   // mensagens de erro da validação (fica vazio se estiver tudo bem)

// 4) Botão Save: validar e gravar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 4a) Campos numéricos: [mínimo, máximo, só números inteiros?, nome para a mensagem]
    //     Vazio é permitido e fica NULL na BD (valor em falta).
    $regras = [
        'age'                    => [10, 100, true,  'Age'],
        'daily_usage_hours'      => [0,  24,  false, 'Daily usage hours'],
        'weekend_extra_hours'    => [0,  24,  false, 'Weekend extra hours'],
        'sleep_duration_hours'   => [0,  24,  false, 'Sleep duration hours'],
        'sleep_quality_score'    => [1,  5,   true,  'Sleep quality'],
        'perceived_stress_score' => [0,  40,  true,  'Perceived stress'],
        'mental_health_index'    => [0,  100, false, 'Mental health index'],
        'academic_performance'   => [0,  4,   false, 'Academic performance (GPA)'],
    ];

    foreach ($regras as $campo => $regra) {
        $valor = trim($_POST[$campo] ?? '');
        $dados[$campo] = $valor;              // guarda o que foi escrito (para voltar a mostrar)

        if ($valor === '') {
            $dados[$campo] = null;            // vazio -> NULL
        } elseif (!is_numeric($valor)) {
            $erros[] = $regra[3] . ' must be a number.';
        } elseif ($regra[2] && filter_var($valor, FILTER_VALIDATE_INT) === false) {
            $erros[] = $regra[3] . ' must be a whole number.';
        } elseif ($valor < $regra[0] || $valor > $regra[1]) {
            $erros[] = $regra[3] . ' must be between ' . $regra[0] . ' and ' . $regra[1] . '.';
        }
    }

    // 4b) Caixas de escolha: o id escolhido tem de existir na tabela auxiliar
    $dados['gender_id']                      = $_POST['gender_id'] ?? '';
    $dados['academic_level_id']              = $_POST['academic_level_id'] ?? '';
    $dados['primary_platform_id']            = $_POST['primary_platform_id'] ?? '';
    $dados['device_type_id']                 = $_POST['device_type_id'] ?? '';
    $dados['social_comparison_frequency_id'] = $_POST['social_comparison_frequency_id'] ?? '';
    $dados['overall_impact_id']              = $_POST['overall_impact_id'] ?? '';
    $dados['late_night_usage']               = $_POST['late_night_usage'] ?? '';

    // array_column tira só a coluna dos ids de cada lista (ex. [1, 2, 3, 4])
    if (!in_array($dados['gender_id'], array_column($generos, 'id_gender'))) {
        $erros[] = 'Choose a valid gender.';
    }
    if (!in_array($dados['academic_level_id'], array_column($niveis, 'id_academic_level'))) {
        $erros[] = 'Choose a valid academic level.';
    }
    if (!in_array($dados['primary_platform_id'], array_column($plataformas, 'id_primary_platform'))) {
        $erros[] = 'Choose a valid platform.';
    }
    if (!in_array($dados['device_type_id'], array_column($dispositivos, 'id_device_type'))) {
        $erros[] = 'Choose a valid device type.';
    }
    if (!in_array($dados['social_comparison_frequency_id'], array_column($comparacoes, 'id_social_comparison_frequency'))) {
        $erros[] = 'Choose a valid social comparison frequency.';
    }
    if (!in_array($dados['overall_impact_id'], array_column($impactos, 'id_overall_impact'))) {
        $erros[] = 'Choose a valid overall impact.';
    }
    if ($dados['late_night_usage'] !== '1' && $dados['late_night_usage'] !== '0') {
        $erros[] = 'Choose Yes or No for late night usage.';
    }

    // 4c) Sem erros: UPDATE na BD e volta à Student found page (seta: Save / UPDATE in DB)
    //     Com erros: não grava e mostra a página outra vez com os erros (seta: Save com dados inválidos)
    if (count($erros) === 0) {
        $stmt = $pdo->prepare(
            'update student set
                age = :age,
                gender_id = :gender_id,
                academic_level_id = :academic_level_id,
                primary_platform_id = :primary_platform_id,
                device_type_id = :device_type_id,
                daily_usage_hours = :daily_usage_hours,
                weekend_extra_hours = :weekend_extra_hours,
                sleep_duration_hours = :sleep_duration_hours,
                sleep_quality_score = :sleep_quality_score,
                late_night_usage = :late_night_usage,
                social_comparison_frequency_id = :social_comparison_frequency_id,
                perceived_stress_score = :perceived_stress_score,
                mental_health_index = :mental_health_index,
                academic_performance = :academic_performance,
                overall_impact_id = :overall_impact_id
             where id_student = :id'
        );
        $stmt->execute([
            ':age'                            => $dados['age'],
            ':gender_id'                      => $dados['gender_id'],
            ':academic_level_id'              => $dados['academic_level_id'],
            ':primary_platform_id'            => $dados['primary_platform_id'],
            ':device_type_id'                 => $dados['device_type_id'],
            ':daily_usage_hours'              => $dados['daily_usage_hours'],
            ':weekend_extra_hours'            => $dados['weekend_extra_hours'],
            ':sleep_duration_hours'           => $dados['sleep_duration_hours'],
            ':sleep_quality_score'            => $dados['sleep_quality_score'],
            ':late_night_usage'               => $dados['late_night_usage'],
            ':social_comparison_frequency_id' => $dados['social_comparison_frequency_id'],
            ':perceived_stress_score'         => $dados['perceived_stress_score'],
            ':mental_health_index'            => $dados['mental_health_index'],
            ':academic_performance'           => $dados['academic_performance'],
            ':overall_impact_id'              => $dados['overall_impact_id'],
            ':id'                             => $id,
        ]);

        header('Location: painel-admin.php?id=' . urlencode($id));
        exit;
    }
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

    <!-- Erros da validação (seta: Save com dados inválidos / mostra erro) -->
    <?php foreach ($erros as $erro): ?>
        <p class="erro"><?= htmlspecialchars($erro) ?></p>
    <?php endforeach; ?>

    <!-- Edit student data: envia por POST para esta mesma página.
         "?? ''" mostra um campo vazio quando o valor é NULL. -->
    <form method="post" action="editar.php">
        <!-- O ID não se edita: vai escondido para o Save saber qual é o estudante -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <table>
            <tr>
                <th>Student ID</th>
                <td><?= htmlspecialchars($id) ?></td>
            </tr>
            <tr>
                <th><label for="age">Age</label></th>
                <td><input type="number" id="age" name="age" value="<?= htmlspecialchars($dados['age'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="gender_id">Gender</label></th>
                <td>
                    <select id="gender_id" name="gender_id">
                        <?php foreach ($generos as $g): ?>
                            <!-- value = id da tabela; "selected" deixa escolhido o valor atual -->
                            <option value="<?= $g['id_gender'] ?>" <?php if ((string) $g['id_gender'] === (string) $dados['gender_id']) echo 'selected'; ?>>
                                <?= htmlspecialchars($g['name_gender']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="academic_level_id">Academic level</label></th>
                <td>
                    <select id="academic_level_id" name="academic_level_id">
                        <?php foreach ($niveis as $n): ?>
                            <option value="<?= $n['id_academic_level'] ?>" <?php if ((string) $n['id_academic_level'] === (string) $dados['academic_level_id']) echo 'selected'; ?>>
                                <?= htmlspecialchars($n['name_academic_level']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="primary_platform_id">Primary platform</label></th>
                <td>
                    <select id="primary_platform_id" name="primary_platform_id">
                        <?php foreach ($plataformas as $p): ?>
                            <option value="<?= $p['id_primary_platform'] ?>" <?php if ((string) $p['id_primary_platform'] === (string) $dados['primary_platform_id']) echo 'selected'; ?>>
                                <?= htmlspecialchars($p['name_primary_platform']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="device_type_id">Device type</label></th>
                <td>
                    <select id="device_type_id" name="device_type_id">
                        <?php foreach ($dispositivos as $d): ?>
                            <option value="<?= $d['id_device_type'] ?>" <?php if ((string) $d['id_device_type'] === (string) $dados['device_type_id']) echo 'selected'; ?>>
                                <?= htmlspecialchars($d['name_device_type']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="daily_usage_hours">Daily usage hours</label></th>
                <td><input type="number" step="0.01" id="daily_usage_hours" name="daily_usage_hours" value="<?= htmlspecialchars($dados['daily_usage_hours'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="weekend_extra_hours">Weekend extra hours</label></th>
                <td><input type="number" step="0.01" id="weekend_extra_hours" name="weekend_extra_hours" value="<?= htmlspecialchars($dados['weekend_extra_hours'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="sleep_duration_hours">Sleep duration hours</label></th>
                <td><input type="number" step="0.01" id="sleep_duration_hours" name="sleep_duration_hours" value="<?= htmlspecialchars($dados['sleep_duration_hours'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="sleep_quality_score">Sleep quality (1-5)</label></th>
                <td><input type="number" id="sleep_quality_score" name="sleep_quality_score" value="<?= htmlspecialchars($dados['sleep_quality_score'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="late_night_usage">Late night usage</label></th>
                <td>
                    <!-- Na BD é boolean: 1 = Yes, 0 = No -->
                    <select id="late_night_usage" name="late_night_usage">
                        <option value="1" <?php if ((string) $dados['late_night_usage'] === '1') echo 'selected'; ?>>Yes</option>
                        <option value="0" <?php if ((string) $dados['late_night_usage'] === '0') echo 'selected'; ?>>No</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="social_comparison_frequency_id">Social comparison</label></th>
                <td>
                    <select id="social_comparison_frequency_id" name="social_comparison_frequency_id">
                        <?php foreach ($comparacoes as $c): ?>
                            <option value="<?= $c['id_social_comparison_frequency'] ?>" <?php if ((string) $c['id_social_comparison_frequency'] === (string) $dados['social_comparison_frequency_id']) echo 'selected'; ?>>
                                <?= htmlspecialchars($c['name_social_comparison_frequency']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="perceived_stress_score">Perceived stress (0-40)</label></th>
                <td><input type="number" id="perceived_stress_score" name="perceived_stress_score" value="<?= htmlspecialchars($dados['perceived_stress_score'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="mental_health_index">Mental health index</label></th>
                <td><input type="number" step="0.01" id="mental_health_index" name="mental_health_index" value="<?= htmlspecialchars($dados['mental_health_index'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="academic_performance">Academic performance (GPA)</label></th>
                <td><input type="number" step="0.01" id="academic_performance" name="academic_performance" value="<?= htmlspecialchars($dados['academic_performance'] ?? '') ?>"></td>
            </tr>
            <tr>
                <th><label for="overall_impact_id">Overall impact</label></th>
                <td>
                    <select id="overall_impact_id" name="overall_impact_id">
                        <?php foreach ($impactos as $i): ?>
                            <option value="<?= $i['id_overall_impact'] ?>" <?php if ((string) $i['id_overall_impact'] === (string) $dados['overall_impact_id']) echo 'selected'; ?>>
                                <?= htmlspecialchars($i['name_overall_impact']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </table>

        <button type="submit">Save</button>  <!-- seta: Save / UPDATE in DB -> Student found page -->
        <!-- seta: Cancel -> Student found page (não grava nada) -->
        <a class="botao" href="painel-admin.php?id=<?= urlencode($id) ?>">Cancel</a>
    </form>
</body>
</html>
