<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include "utils.php";
check_login();
include "database.php";

$nome = $_POST["nome"] ?? "";
$data = $_POST["data"] ?? "";
$genero = $_POST["genero"] ?? "";
$sinopse = $_POST["sinopse"] ?? "";
$autor = trim($_POST["autor"] ?? "");
$capa = $_POST["capa"] ?? "";
$txt = $_POST["txt"] ?? "";
$novo_isbn = filter_var($_POST["isbn"] ?? "", FILTER_VALIDATE_INT);
$isbn_livro = (int) ($_SESSION["isbn_livro"] ?? 0);

if (!$novo_isbn || $novo_isbn <= 0) {
    echo "ISBN inválido.";
    exit;
}

$check = $conn->query("SELECT isbn_livro FROM livro WHERE isbn_livro = " . (int) $novo_isbn . " AND isbn_livro != " . $isbn_livro);
if ($check && $check->fetch_assoc()) {
    echo "Já existe um livro com este ISBN.";
    exit;
}

$nome = $conn->real_escape_string($nome);
$data = $conn->real_escape_string($data);
$genero = $conn->real_escape_string($genero);
$sinopse = $conn->real_escape_string($sinopse);
$autor = $conn->real_escape_string($autor);
$capa = $conn->real_escape_string($capa);
$txt = $conn->real_escape_string($txt);

$data_sql = "NULL";
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
    $data_sql = "'$data'";
}

$conn->begin_transaction();
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

$sucesso = true;
if ((int) $novo_isbn !== $isbn_livro) {
    $sucesso = $sucesso && $conn->query("UPDATE autor SET isbn_livro = " . (int) $novo_isbn . " WHERE isbn_livro = " . $isbn_livro);
    $sucesso = $sucesso && $conn->query("UPDATE livro_lista SET isbn_livro = " . (int) $novo_isbn . " WHERE isbn_livro = " . $isbn_livro);
    $sucesso = $sucesso && $conn->query("UPDATE usuario_livro SET isbn_livro = " . (int) $novo_isbn . " WHERE isbn_livro = " . $isbn_livro);
}

$sql = "UPDATE livro SET
    isbn_livro = " . (int) $novo_isbn . ",
    nome = '$nome',
    data_lancamento = $data_sql,
    genero = '$genero',
    sinopse = '$sinopse',
    endereco_capa = '$capa',
    endereco_conteudo = '$txt'
    WHERE isbn_livro = " . $isbn_livro;

$sucesso = $sucesso && $conn->query($sql);

if ($sucesso && $autor !== "") {
    $autor_atual = $conn->query("SELECT id_autor FROM autor WHERE isbn_livro = " . (int) $novo_isbn);

    if ($autor_atual && $autor_atual->fetch_assoc()) {
        $sucesso = $conn->query("UPDATE autor SET nome_autor = '$autor' WHERE isbn_livro = " . (int) $novo_isbn);
    } else {
        $sucesso = $conn->query("INSERT INTO autor (nome_autor, isbn_livro) VALUES ('$autor', " . (int) $novo_isbn . ")");
    }
}

$conn->query("SET FOREIGN_KEY_CHECKS = 1");

if ($sucesso) {
    $conn->commit();
    $_SESSION["isbn_livro"] = (int) $novo_isbn;

    if (isset($_SESSION["isbn_editora"] ) && $_SESSION["isbn_editora"] !== null) {
        header("Location: editora.php");
    } else {
        header("Location: adm.php");
    }
    exit;
}

$conn->rollback();
echo "Não foi possível atualizar o livro: " . $conn->error;
?>