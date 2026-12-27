<?php
include "database.php";

session_start();

$id_livro = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_livro) {
    header("Location: adm.php");
    exit;
}

$tem_id_livro = $conn->query("SHOW COLUMNS FROM livro LIKE 'id_livro'")->fetch_assoc();
if ($tem_id_livro) {
    $data = $conn->query("SELECT isbn_livro, nome, sinopse, endereco_capa, endereco_conteudo, isbn_editora, data_lancamento, genero FROM livro WHERE id_livro = " . $id_livro);
} else {
    $data = $conn->query("SELECT isbn_livro, nome, sinopse, endereco_capa, endereco_conteudo, isbn_editora, data_lancamento, genero FROM livro WHERE isbn_livro = " . $id_livro);
}
$row = $data->fetch_assoc();

if (!$row) {
    header("Location: adm.php");
    exit;
}

$isbn_livro = (int) $row["isbn_livro"];
$_SESSION["isbn_livro"] = $isbn_livro;

$nome = $row["nome"];
$sinopse = $row["sinopse"];
$endereco_capa = $row["endereco_capa"];
$endereco_conteudo = $row["endereco_conteudo"];
$isbn_editora = (int) $row["isbn_editora"];
$data_livro = $row["data_lancamento"] ?? "Data do livro não encontrada";
$genero = $row["genero"] ?? "Genero não encontrado";

$autor = "";
$data = $conn->query("SELECT nome_autor FROM autor WHERE isbn_livro = " . $isbn_livro);
while ($row = $data->fetch_assoc()) {
    $autor = $row["nome_autor"];
}

$editora = "Editora não encontrada";
$data = $conn->query("SELECT nome FROM editora WHERE isbn_editora = " . $isbn_editora);
while ($row = $data->fetch_assoc()) {
    $editora = $row["nome"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nome ?></title>
    <link rel="stylesheet" href="root.css">
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <header>
        <div id="logo" onclick="menu()">
            <img src="src/book-icon.png">
            <h1>Books for All</h1>
        </div>
    </header>

    <main class="admin-edit-page">
        <section id="book-details">
            <aside class="admin-cover-column">
                <div id="book-cover">
                    <img src="<?php echo $endereco_capa ?>" alt="Capa do livro">
                </div>
            </aside>

            <form class="admin-edit-form" name="form" method="POST" action="update.php">
                <h2>Editar livro</h2>

                <div id="book-info">
                    <div class="form-field">
                        <label for="isbn">ISBN</label>
                        <input type="text" name="isbn" id="isbn" value="<?php echo $isbn_livro ?>">
                    </div>

                    <div class="form-field">
                        <label for="nome">Nome</label>
                        <input type="text" name="nome" id="nome" value="<?php echo $nome ?>">
                    </div>

                    <div class="form-field">
                        <label for="autor">Autor</label>
                        <input type="text" name="autor" id="autor" value="<?php echo $autor ?>">
                    </div>

                    <div class="form-field">
                        <label for="data">Data de lançamento</label>
                        <input type="text" name="data" id="data" value="<?php echo $data_livro ?>">
                    </div>

                    <div class="form-field">
                        <label for="genero">Gênero</label>
                        <input type="text" name="genero" id="genero" value="<?php echo $genero ?>">
                    </div>

                    <div class="form-field">
                        <label>Editora</label>
                        <p id="editora" class="readonly-field"><?php echo $editora ?></p>
                    </div>

                    <div class="form-field form-field-wide">
                        <label for="sinopse">Sinopse</label>
                        <textarea name="sinopse" id="sinopse"><?php echo $sinopse ?></textarea>
                    </div>

                    <div class="form-field form-field-wide">
                        <label for="capa">SRC da capa</label>
                        <input type="text" name="capa" id="capa" value="<?php echo $endereco_capa ?>">
                    </div>

                    <div class="form-field form-field-wide">
                        <label for="txt">SRC do TXT</label>
                        <input type="text" name="txt" id="txt" value="<?php echo $endereco_conteudo ?>">
                    </div>
                </div>

                <button class="admin-update-button" type="submit">Atualizar livro</button>
            </form>
        </section>
    </main>

    <footer></footer>

    <script>
        function menu() {
            window.location.href = 'index.php';
        }
    </script>
</body>

</html>
