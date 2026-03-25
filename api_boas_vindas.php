<?php
$nome = $_GET["nome"] ?? "Visitante";

echo json_encode([
    "mensagem" => "Ola, $nome"
]);