<?php
$server = "sql103.infinityfree.com";
$database = "if0_43789672_books_for_all";
$password = "lqOxJRn10f7P";
$database = "if0_43789672_XXX";

$conn = new mysqli($server, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro na conexão com o banco: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>