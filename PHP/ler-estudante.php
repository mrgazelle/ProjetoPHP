<?php
// ler-estudante.php: lê UM estudante pelo ID, com os nomes das 6 tabelas auxiliares.
// Usado pela detalhes.php e pela painel-admin.php, para o select não estar repetido.
// Como o db.php: faz-se  require 'ler-estudante.php';  depois de ter $pdo e $id.
// No fim fica $estudante com os dados (array), ou false se o ID não existir.

$stmt = $pdo->prepare(
    'select s.id_student, s.age, s.daily_usage_hours, s.weekend_extra_hours,
            s.sleep_duration_hours, s.sleep_quality_score,
            if(s.late_night_usage, \'Yes\', \'No\') as late_night_usage,
            s.perceived_stress_score, s.mental_health_index, s.academic_performance,
            g.name_gender                      as gender,
            a.name_academic_level              as academic_level,
            p.name_primary_platform            as primary_platform,
            d.name_device_type                 as device_type,
            c.name_social_comparison_frequency as social_comparison,
            o.name_overall_impact              as overall_impact
     from student s
     join gender                      g on g.id_gender                      = s.gender_id
     join academic_level              a on a.id_academic_level              = s.academic_level_id
     join primary_platform            p on p.id_primary_platform            = s.primary_platform_id
     join device_type                 d on d.id_device_type                 = s.device_type_id
     join social_comparison_frequency c on c.id_social_comparison_frequency = s.social_comparison_frequency_id
     join overall_impact              o on o.id_overall_impact              = s.overall_impact_id
     where s.id_student = :id'
);
$stmt->execute([':id' => $id]);              // :id é substituído pelo ID (prepared statement)
$estudante = $stmt->fetch(PDO::FETCH_ASSOC); // uma linha, ou false se o ID não existir
