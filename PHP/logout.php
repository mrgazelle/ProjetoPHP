<?php
// logout: não tem ecrã. Termina a sessão e volta à Login page.
session_start();     // é preciso abrir a sessão para a poder destruir
$_SESSION = [];      // apaga os dados guardados (o perfil)
session_destroy();   // termina a sessão no servidor
header('Location: index.php');
exit;
