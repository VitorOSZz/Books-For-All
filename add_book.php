<?php
session_start();
include("database.php");

header("Content-Type: application/json");

if (!isset($_SESSION["isbn_editora"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Faça login como editora."
    ]);
    exit;
}

$isbn_editora = (int) $_SESSION["isbn_editora"];

$sql = "SELECT COALESCE(MAX(isbn_livro), 0) AS ultimo_isbn FROM livro";
$query = $conn->query($sql);
$row = $query->fetch_assoc();
$isbn = ((int) $row["ultimo_isbn"]) + 1;

$nome = "Novo livro " . $isbn;
$capa = "src/Capa Books for All/Novo livro " . $isbn . ".png";
$conteudo = "src/Livros Book for All/Novo livro " . $isbn . ".txt";

$sql = "INSERT INTO livro (
    isbn_livro,
    nome,
    num_pag,
    sinopse,
    endereco_capa,
    endereco_conteudo,
    isbn_editora
) VALUES (
    '$isbn',
    '$nome',
    0,
    'Adicione uma sinopse.',
    '$capa',
    '$conteudo',
    '$isbn_editora'
)";

if ($conn->query($sql)) {
    echo json_encode([
        "success" => true,
        "id_livro" => $conn->insert_id,
        "isbn" => $isbn
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
}
?>