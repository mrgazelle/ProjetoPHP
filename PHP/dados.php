<?php
// Dados de exemplo (fase 1): 4 estudantes fixos, copiados de sql/database.sql.
// Já com os nomes (ex. 'Instagram') em vez dos números das tabelas auxiliares.
// Na fase 2 isto é substituído por consultas à base de dados.
// A chave de cada estudante é o seu ID, para o encontrar facilmente: $estudantes['STU_2024000']

$estudantes = [
    'STU_2024000' => [
        'id_student'               => 'STU_2024000',
        'age'                      => 19,
        'gender'                   => 'Female',
        'academic_level'           => 'Undergraduate',
        'primary_platform'         => 'Snapchat',
        'device_type'              => 'Smartphone',
        'daily_usage_hours'        => 7.5,
        'weekend_extra_hours'      => 1.5,
        'sleep_duration_hours'     => 5.9,
        'sleep_quality_score'      => 2,
        'late_night_usage'         => 'Yes',
        'social_comparison'        => 'Always',
        'perceived_stress_score'   => 20,
        'mental_health_index'      => 73,
        'academic_performance'     => 2.73,
        'overall_impact'           => 'Neutral',
    ],
    'STU_2024001' => [
        'id_student'               => 'STU_2024001',
        'age'                      => 19,
        'gender'                   => 'Female',
        'academic_level'           => 'Undergraduate',
        'primary_platform'         => 'Instagram',
        'device_type'              => 'Smartphone',
        'daily_usage_hours'        => 4.6,
        'weekend_extra_hours'      => 1.3,
        'sleep_duration_hours'     => 7.9,
        'sleep_quality_score'      => 3,
        'late_night_usage'         => 'Yes',
        'social_comparison'        => 'Sometimes',
        'perceived_stress_score'   => 17,
        'mental_health_index'      => 90,
        'academic_performance'     => 3.21,
        'overall_impact'           => 'Beneficial',
    ],
    'STU_2024002' => [
        'id_student'               => 'STU_2024002',
        'age'                      => 17,
        'gender'                   => 'Female',
        'academic_level'           => 'High School',
        'primary_platform'         => 'TikTok',
        'device_type'              => 'Smartphone',
        'daily_usage_hours'        => 10.9,
        'weekend_extra_hours'      => 1.7,
        'sleep_duration_hours'     => 5.2,
        'sleep_quality_score'      => 1,
        'late_night_usage'         => 'Yes',
        'social_comparison'        => 'Frequently',
        'perceived_stress_score'   => 18,
        'mental_health_index'      => 70,
        'academic_performance'     => 3.0,
        'overall_impact'           => 'Neutral',
    ],
    'STU_2024003' => [
        'id_student'               => 'STU_2024003',
        'age'                      => 16,
        'gender'                   => 'Female',
        'academic_level'           => 'High School',
        'primary_platform'         => 'YouTube',
        'device_type'              => 'Tablet',
        'daily_usage_hours'        => 6.0,
        'weekend_extra_hours'      => 2.3,
        'sleep_duration_hours'     => 7.6,
        'sleep_quality_score'      => 4,
        'late_night_usage'         => 'Yes',
        'social_comparison'        => 'Sometimes',
        'perceived_stress_score'   => 15,
        'mental_health_index'      => 82,
        'academic_performance'     => 3.42,
        'overall_impact'           => 'Beneficial',
    ],
];

// Listas para as caixas de escolha (filtros e edição), iguais às tabelas auxiliares da BD
$plataformas  = ['Instagram', 'LinkedIn', 'Reddit', 'Snapchat', 'TikTok', 'X (Twitter)', 'YouTube'];
$niveis       = ['High School', 'Undergraduate', 'Postgraduate'];
$generos      = ['Female', 'Male', 'Non-Binary', 'Prefer not to say'];
$dispositivos = ['Laptop/PC', 'Smartphone', 'Tablet'];
$comparacoes  = ['Never', 'Rarely', 'Sometimes', 'Frequently', 'Always'];
$impactos     = ['Beneficial', 'Neutral', 'Negative'];
