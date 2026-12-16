<?php
// intro-admin: só para o perfil ADMIN.
session_start();
// Se não houver sessão com o perfil 'admin', volta à Login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>intro-admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>intro-admin</h1>

    <!-- Project introduction: o mesmo texto nas três páginas intro -->
    <h2>Project introduction</h2>
    <p>
        This website shows data about the impact of social media on the lives of 4500 students
        (Kaggle dataset "Social Media Impact on Life"). It covers daily usage hours, main platform,
        sleep, stress, mental health and academic performance.
    </p>
    <p>
        Guests can read this introduction and create an account. Users can view the student list
        and details. Admins can search, edit and delete students.
    </p>

    <!-- Botões do diagrama -->
    <a class="botao" href="painel-admin.php">Student Manager</a>  <!-- seta: intro-admin -> Admin panel page -->
    <a class="botao" href="logout.php">Logout</a>                 <!-- seta: intro-admin -> Login page -->
</body>
</html>
