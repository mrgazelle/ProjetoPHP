<?php
// Copia este ficheiro para config.php e preenche. config.php NUNCA vai para o GitHub (.gitignore).
// Cada ambiente tem o seu config.php:
//  - no teu computador (XAMPP): valores abaixo
//  - na Hostinger: criado uma vez no servidor, com as credenciais que o professor deu
return [
    'db_host' => 'localhost',           // na Hostinger costuma ser também 'localhost'
    'db_name' => 'social_media',        // Hostinger: nome da base de dados do professor
    'db_user' => 'root',                // Hostinger: utilizador da base de dados
    'db_pass' => '',                    // XAMPP: vazio. Hostinger: a password da base de dados
];
