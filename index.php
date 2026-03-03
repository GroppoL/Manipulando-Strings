 <!-- Atividade feita por Victor Luiz e Lívia Groppo -->

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastro</h1>

    <form method="POST">
        <label for="nome">Nome completo: </label>
        <input type="text" id="nome" name="nome" required>
        <br>
        <label for="email">Email: </label>
        <input type="email" id="email" name="email" required>
        <br>
        <label for="frase">Frase de apresentação: </label>
        <textarea id="frase" name="frase" required></textarea>
        <br>

        <button type="submit">Enviar</button>
    </form>

    <?php
    require_once 'Usuario.php';

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = new Usuario(
            $_POST['nome'],
            $_POST['email'],
            $_POST['frase']
        );

        $usuario->mostrarInformacao();
        }
    ?>
    
</body>
</html>

