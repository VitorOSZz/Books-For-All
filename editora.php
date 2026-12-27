<?php
session_start();
if (!isset($_SESSION["isbn_editora"])) {
    die("Por favor logue como uma editora.");
}

include("database.php");
$isbn_editora = $_SESSION["isbn_editora"];
$sql = "SELECT nome FROM editora WHERE isbn_editora = '$isbn_editora'";
$query = $conn->query($sql);
$row = $query->fetch_assoc();

$nome = $row ? $row["nome"] : "Editora não encontrada";

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nome ?></title>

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
        <div id="buttons">
            <button type="button" onclick="add_book()">Adicionar livro</button>
        </div>

        <?php
            $tem_id_livro = $conn->query("SHOW COLUMNS FROM livro LIKE 'id_livro'")->fetch_assoc();

            if ($tem_id_livro) {
                $sql = "SELECT id_livro, nome, endereco_capa FROM livro WHERE isbn_editora = '$isbn_editora'";
            } else {
                $sql = "SELECT isbn_livro AS id_livro, nome, endereco_capa FROM livro WHERE isbn_editora = '$isbn_editora'";
            }

            $query = $conn->query($sql);

            $book = 0;
            $rows = 0;
            while ($row = $query->fetch_assoc()) {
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

                $book++;
                if ($book % 5 == 0) {
                    echo "</div>";
                    $rows++;
                }
            }
        ?>
    </main>

    <footer></footer>

    <script>
        async function add_book() {
            try {
                const response = await fetch("add_book.php", {
                    method: "POST"
                });

                const texto = await response.text();

                let result;
                try {
                    result = JSON.parse(texto);
                } catch (error) {
                    throw new Error("O servidor não devolveu uma resposta JSON válida: " + texto);
                }

                if (!response.ok) {
                    throw new Error(result.message);
                }

                window.location.href = "adm_livro_info.php?id=" + (result.id_livro || result.isbn);
            } catch (error) {
                console.error(error);
                alert(error.message || "Erro ao adicionar livro.");
            }
        }
    </script>
</body>
</html>