<?php


include "conectar.php";

$nome = $_POST["nome"] ?? null;
$email = $_POST["email"] ?? null;
$senha = $_POST["senha"] ?? null;

$senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

if ($nome) {
    $verificaEmail = "SELECT id FROM usuarios WHERE email = '$email'";
    $resultado = $conn->query($verificaEmail);

    if ($resultado->num_rows > 0) {
        echo "Este e-mail já está cadastrado. <a href='cadastro.html'>Tente outro</a>. ou faça login <a href='login.html'>Login</a>. ";
        exit();
    }

    $sql = "INSERT INTO usuarios (nome, email, senha_hash) VALUES ('$nome', '$email', '$senhaCriptografada')";

    if ($conn->query($sql) === TRUE) {
        header("Location: login.html");
        exit();
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }
} else {
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario["senha_hash"])) {
            header("Location: sistema.html");
            exit();
        } else {
            echo "Senha incorreta.";
        }
    } else {
        echo "Usuário não encontrado.";
    }
}

$conn->close();
?>