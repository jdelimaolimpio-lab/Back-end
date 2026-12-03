<?php

session_start(); // Inicia ou recupera a sessão que será encerrada.

session_destroy(); // Apaga os dados da sessão e desconecta o usuário.

header("Location: login.html"); // Redireciona para a tela de login.
exit; // Encerra o script depois do redirecionamento.

?>
