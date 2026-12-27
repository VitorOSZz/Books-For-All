<?php
    include ("database.php");
    session_start();
    
    /* Colocar check_login with admin */
    include "utils.php";
    check_login();

    if ($_SESSION["adm"] == false) {
        echo "fodasse";
    }

    $tem_id_livro = $conn->query("SHOW COLUMNS FROM livro LIKE 'id_livro'")->fetch_assoc();
    if ($tem_id_livro) {
        $sql = "SELECT id_livro, nome, endereco_capa FROM livro";
    } else {
        $sql = "SELECT isbn_livro AS id_livro, nome, endereco_capa FROM livro";
    }
    $query = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="root.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <header>
        <div id="logo">
            <img src="src/book-icon.png">
            <h1>Books for All</h1>
        </div>
    </header>

    <main id="adm-area">
        <?php 
            $book = 0;
            $rows = 0;
            while($row = $query->fetch_assoc()) {
                if ($book % 5 == 0) {
                    echo "<div class='adm-book-row' id='$rows'>";
                }

                $id_livro = (int) $row['id_livro'];
                $capa = $row['endereco_capa'];
                $style = "width: 100%; height: 100%; object-fit: cover;";
                echo "
                    <a href='adm_livro_info.php?id=$id_livro' class='book' id='$id_livro'>
                    <img src='$capa' style='$style'>
                    </a>";

                $book += 1;
                if ($book % 5 == 0) {
                    echo "</div>";
                    $rows += 1;
                }
            }
            


        ?>
    </main>

    <footer>
        p
    </footer>
    
</body>
</html>