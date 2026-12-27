<?php
    session_start();
    $id_usuario = $_SESSION["id_usuario"];
    $id_livro = $_GET["id_livro"];
    include ('database.php');
    $sql = "SELECT pagina FROM usuario_livro WHERE isbn_livro = $id_livro AND id_usuario = $id_usuario";
    $query = $conn -> query($sql);

    if($query->num_rows == 0) {
        $page = 1;
    }
    else {
        While ($row = $query->fetch_assoc()) {
            $page = $row['pagina'];
        }
    }
    $send = ["page" => $page];
    echo json_encode($send);

?>