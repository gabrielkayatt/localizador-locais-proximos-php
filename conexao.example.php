<?php
    $host = "localhost";
    $banco = "seu_banco";
    $usuario = "seu_usuario";
    $senha = "sua_senha";

    try {
        $pdo = new PDO(
            "mysql:host=$host; dbname=$banco; charset=utf8mb4",
            $usuario,
            $senha
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

    } catch (PDOException $e) {
        http_response_code(500);
        exit("Erro ao conectar ao banco de dados.");
    }
