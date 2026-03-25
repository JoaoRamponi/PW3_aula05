<?php
header("Content-Type: application/json; charset=utf-8");

$turma = [
    "nome" => "3AMS",
    "periodo" => "tarde",
    "quantidade_alunos" => 32,
    "disciplinas" => ["PW3", "BD2", "QTS", "TCC", "PAM2"]
];

http_response_code(200);
echo json_encode($turma, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);