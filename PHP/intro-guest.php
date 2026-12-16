<?php
// intro-guest: página do convidado. Não inicia sessão (GUEST não tem sessão).
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>intro-guest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>intro-guest</h1>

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
    <a class="botao" href="registo.php">Create user</a>  <!-- seta: intro-guest -> Register page -->
    <a class="botao" href="index.php">Login</a>          <!-- seta: intro-guest -> Login page -->
</body>
</html>
