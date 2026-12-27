<?php
    include ("database.php");


    $name = $_POST["name"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';
    $password_confirm = $_POST["password_confirm"] ?? '';

    try {

        $regexName = "/^[\p{L}\p{N}_]+(?:[ '-][\p{L}\p{N}_]+)*$/u";
        $regexEmail = "/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/";
        $regexPassword = "/^(?=.*[A-Za-z])(?=.*\d).{4,20}$/";

        if (!preg_match($regexName, $name)) {
            throw new Exception("Nome inválido.");
        }

        if (!preg_match($regexEmail, $email)) {
            throw new Exception("Email inválido.");
        }

        if (!preg_match($regexPassword, $password)) {
            throw new Exception("A senha deve possuir entre 4 e 20 caracteres, pelo menos uma letra e um número.");
        }

        if ($password !== $password_confirm) {
            throw new Exception("Senhas diferentes.");
        }

    } catch (Exception $e) {
        echo $e->getMessage();
        exit;
    }
    
    try {
        $sql = "INSERT INTO usuario (nome, email, senha) VALUES ('$name', '$email', '$password')";
        $conn -> query($sql);

        header("Location: login.php");
    } catch (Exception $e) {

        if ($e->getCode() == 1062) {
            die("Não foi possível alguma informação já pertence a outra conta!");
        }

        echo $e->getMessage();
    }

?>
