<?php
session_start(); // Inicia a sessão que guardará os dados do usuário autenticado.
include "config/conexao.php"; // Carrega a conexão com o banco.

// $_POST recebe o e-mail e a senha enviados pelo formulário de login.
$email = $_POST["email"];
$senha = $_POST["senha"];

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$resultado = $conexao->query($sql); // Executa a busca da conta pelo e-mail.

// rowCount() verifica se a consulta encontrou uma conta.
if ($resultado->rowCount() > 0) {
    $usuario = $resultado->fetch(PDO::FETCH_ASSOC); // fetch pega a conta em formato associativo.
    
    // password_verify compara a senha digitada com o hash salvo no banco.
    if (password_verify($senha, $usuario['senha'])) {
        // $_SESSION guarda o nome para identificar o usuário nas próximas páginas.
        $_SESSION["usuario"] = $usuario['nome'];
        // header redireciona para a página inicial depois do login.
        header("Location: index.php");
        // exit encerra este script após o redirecionamento.
        exit;
    } else {
        echo "Senha incorreta! <br><a href='login.html'>Tentar novamente</a>";
    }
} else {
    echo "Usuário não encontrado! <br><a href='login.html'>Tentar novamente</a>";
}
?>
