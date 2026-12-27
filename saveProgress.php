<?php
    session_start();
    $id_usuario = $_SESSION["id_usuario"];
    $id_livro = $_SESSION["id_livro"];
    $pagina = $_GET['pagina'] ?? null;
    include ('database.php');
    $sql = "SELECT pagina FROM usuario_livro WHERE isbn_livro = $id_livro AND id_usuario = $id_usuario";
    $query = $conn -> query($sql);

    if($query->num_rows == 0) {
        $sql = "INSERT INTO usuario_livro (isbn_livro, id_usuario, pagina) VALUES ($id_livro, $id_usuario, $pagina)";
        $query = $conn -> query($sql);
        $row = $query->fetch_assoc();
        $row;
    }
    else if($query->num_rows == 1) {
        $sql = "UPDATE usuario_livro SET pagina = $pagina WHERE isbn_livro = $id_livro AND id_usuario = $id_usuario";
        $query = $conn -> query($sql);
        $row = $query->fetch_assoc();
        $row;
    }

?>