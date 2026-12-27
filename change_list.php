
<?php
session_start();
include "database.php";

include "utils.php";
check_login();

ini_set("display_errors", 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

try {
    if (!isset($_SESSION["id_usuario"])) {
        throw new Exception("Usuário não autenticado.");
    }

    if (!isset($_POST["id_book"], $_POST["id_lista"])) {
        throw new Exception("Dados incompletos.");
    }

    $id_usuario = (int) $_SESSION["id_usuario"];
    $id_book = (int) $_POST["id_book"];
    $id_lista = (int) $_POST["id_lista"];

    if ($id_book <= 0 || $id_lista <= 0) {
        throw new Exception("Identificadores inválidos.");
    }

    $conn->begin_transaction();

    $list_query = $conn->prepare("SELECT id_lista FROM lista WHERE id_lista = ? AND id_usuario = ?");
    $list_query->bind_param("ii", $id_lista, $id_usuario);
    $list_query->execute();
    if (!$list_query->get_result()->fetch_assoc()) {
        throw new Exception("Lista não encontrada.");
    }

    $book_query = $conn->prepare("SELECT isbn_livro FROM livro WHERE isbn_livro = ?");
    $book_query->bind_param("i", $id_book);
    $book_query->execute();
    if (!$book_query->get_result()->fetch_assoc()) {
        throw new Exception("Livro não encontrado.");
    }

    $existing_query = $conn->prepare("SELECT isbn_livro FROM livro_lista WHERE isbn_livro = ? AND id_lista = ?");
    $existing_query->bind_param("ii", $id_book, $id_lista);
    $existing_query->execute();
    if ($existing_query->get_result()->fetch_assoc()) {
        $change_query = $conn->prepare("DELETE FROM livro_lista WHERE isbn_livro = ? AND id_lista = ?");
        $change_query->bind_param("ii", $id_book, $id_lista);
    } else {
        $change_query = $conn->prepare("INSERT INTO livro_lista (id_lista, isbn_livro) VALUES (?, ?)");
        $change_query->bind_param("ii", $id_lista, $id_book);
    }

    if (!$change_query->execute()) {
        throw new Exception("Não foi possível atualizar a lista.");
    }
    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Livro atualizado com sucesso!"
    ]);

} catch (Throwable $e) {
    if (isset($conn) && $conn->connect_errno === 0) {
        $conn->rollback();
    }
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
    
