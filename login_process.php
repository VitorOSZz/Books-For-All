<?php
include("database.php");
$email = $_POST['email'];
$senha = $_POST['senha'];

try {
    $sql = "SELECT id_usuario, email, senha, is_adm FROM usuario WHERE email = '$email'";
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();

    if ($row == true) {

        if ($row["senha"] !== $senha) {
            die("Senha incorreta!");
        }

        session_start();
        
        if ($row["is_adm"] == true) {
            $_SESSION["id_usuario"] = $row["id_usuario"];
            $_SESSION["adm"] = $row["is_adm"];
            $_SESSION["isbn_editora"] = null;
            header("Location: adm.php");
        } else {
            $_SESSION["adm"] = $row["is_adm"];
            $_SESSION["id_usuario"] = $row["id_usuario"];
            $_SESSION["isbn_editora"] = null;
            header("Location: index.php");
        }
    } else {

        $sql = "SELECT isbn_editora, senha FROM editora WHERE email = '$email'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();

        if ($row == true) {
            if ($row["senha"] !== $senha) {
                die("Senha incorreta!");
            }

            session_start();
            $_SESSION["isbn_editora"] = $row["isbn_editora"];
            header("Location: editora.php");
        } else {
            echo "login not found";
        }
    }

} catch (Exception $e) {
    echo $e->getMessage();
}

?>
