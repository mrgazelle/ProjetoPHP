<?php
// Student list page: só para o perfil USER. Lê os estudantes da base de dados.
session_start();
// Se não houver sessão com o perfil 'user', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: index.php');
    exit;
}

// Ligação à base de dados ($pdo)
require 'db.php';

// 1) Ler os filtros e a página que vêm no endereço (GET). Se não vierem, ficam vazios.
$filtroId         = trim($_GET['id'] ?? '');
$filtroPlataforma = $_GET['platform'] ?? '';   // id da plataforma (ex. '5' = TikTok)
$filtroHoras      = trim($_GET['hours'] ?? '');
$filtroNivel      = $_GET['level'] ?? '';      // id do nível (ex. '1' = High School)
$pagina           = (int) ($_GET['page'] ?? 1);
if ($pagina < 1) {
    $pagina = 1;
}
$porPagina = 25;

// 2) Opções das caixas de escolha, lidas das tabelas auxiliares (sem dados do utilizador: query simples)
$plataformas = $pdo->query('select id_primary_platform, name_primary_platform from primary_platform order by name_primary_platform')->fetchAll(PDO::FETCH_ASSOC);
$niveis      = $pdo->query('select id_academic_level, name_academic_level from academic_level order by id_academic_level')->fetchAll(PDO::FETCH_ASSOC);

// 3) Montar o where: um "and ... :nome" por cada filtro preenchido.
//    Os valores NUNCA vão dentro do texto do SQL: vão para $valores e substituem os :nome (prepared statement).
$where   = ' where 1=1';   // 1=1 é sempre verdade: assim todos os filtros podem começar por and
$valores = [];

if ($filtroId !== '') {
    $where .= ' and s.id_student like :id';
    $valores[':id'] = '%' . $filtroId . '%';        // % = qualquer texto antes/depois (ID "contém")
}
if ($filtroPlataforma !== '') {
    $where .= ' and s.primary_platform_id = :platform';
    $valores[':platform'] = (int) $filtroPlataforma;
}
if ($filtroHoras !== '') {
    $where .= ' and s.daily_usage_hours >= :hours';
    $valores[':hours'] = (float) $filtroHoras;
}
if ($filtroNivel !== '') {
    $where .= ' and s.academic_level_id = :level';
    $valores[':level'] = (int) $filtroNivel;
}

// 4) Contar quantos estudantes passam nos filtros (para saber quantas páginas há)
$stmt = $pdo->prepare('select count(*) from student s' . $where);
$stmt->execute($valores);
$total = (int) $stmt->fetchColumn();

$totalPaginas = (int) ceil($total / $porPagina);
if ($totalPaginas < 1) {
    $totalPaginas = 1;
}
if ($pagina > $totalPaginas) {
    $pagina = $totalPaginas;
}
$offset = ($pagina - 1) * $porPagina;   // quantos estudantes saltar (página 2 -> salta 25)

// 5) Buscar só os estudantes desta página, com os nomes das tabelas auxiliares (JOIN)
//    LIMIT e OFFSET são números inteiros calculados aqui (não vêm do utilizador), por isso podem ir no texto.
$sql = 'select s.id_student, s.age, s.daily_usage_hours,
               a.name_academic_level   as academic_level,
               p.name_primary_platform as primary_platform
        from student s
        join academic_level   a on a.id_academic_level   = s.academic_level_id
        join primary_platform p on p.id_primary_platform = s.primary_platform_id'
     . $where
     . ' order by s.id_student limit ' . $porPagina . ' offset ' . $offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($valores);
$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 6) Links das páginas: mantêm os filtros e mudam só o número da página
$filtros = ['id' => $filtroId, 'platform' => $filtroPlataforma, 'hours' => $filtroHoras, 'level' => $filtroNivel];
$linkAnterior = 'lista.php?' . http_build_query($filtros + ['page' => $pagina - 1]);
$linkSeguinte = 'lista.php?' . http_build_query($filtros + ['page' => $pagina + 1]);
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
                <!-- value = id da tabela; "selected" mantém escolhida a opção filtrada -->
                <option value="<?= $p['id_primary_platform'] ?>" <?php if ((string) $p['id_primary_platform'] === $filtroPlataforma) echo 'selected'; ?>>
                    <?= htmlspecialchars($p['name_primary_platform']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="hours">Min. daily hours</label>
        <input type="number" id="hours" name="hours" step="0.1" min="0" value="<?= htmlspecialchars($filtroHoras) ?>">

        <label for="level">Level</label>
        <select id="level" name="level">
            <option value="">All</option>
            <?php foreach ($niveis as $n): ?>
                <option value="<?= $n['id_academic_level'] ?>" <?php if ((string) $n['id_academic_level'] === $filtroNivel) echo 'selected'; ?>>
                    <?= htmlspecialchars($n['name_academic_level']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Apply filters</button>
    </form>

    <!-- Lista de estudantes -->
    <?php if ($total === 0): ?>
        <p class="erro">No students found.</p>
    <?php else: ?>
        <p><?= $total ?> students found. Page <?= $pagina ?> of <?= $totalPaginas ?>.</p>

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

        <!-- Paginação: só mostra Previous/Next se houver página antes/depois -->
        <?php if ($pagina > 1): ?>
            <a class="botao" href="<?= htmlspecialchars($linkAnterior) ?>">Previous</a>
        <?php endif; ?>
        <?php if ($pagina < $totalPaginas): ?>
            <a class="botao" href="<?= htmlspecialchars($linkSeguinte) ?>">Next</a>
        <?php endif; ?>
    <?php endif; ?>

    <p>
        <!-- seta: Student list page -> intro-user -->
        <a class="botao" href="intro-user.php">Back</a>
    </p>
</body>
</html>
