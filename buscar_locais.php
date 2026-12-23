<?php
    header("Content-Type: application/json; charset=utf-8");
    require_once "conexao.php";
    /*
        Recebe os dados enviados pelo
        JavaScript para o PHP e
        converte em um array
    */
    $dados = json_decode(
        file_get_contents("php://input"),
        true
    );

    /*
        Verifica se a latitude e a longitude
        existem e são numéricas
    */

    if (
        !isset($dados["latitude"], $dados["longitude"]) ||
        !is_numeric($dados["latitude"]) ||
        !is_numeric($dados["longitude"])
    ) {
        http_response_code(400);
        echo json_encode(["erro" => "Coordenadas inválidas."]);
        exit;
    }

    $lat = (float) $dados["latitude"];
    $lon = (float) $dados["longitude"];

    /* 
        Validar as coordenadas garantindo 
        que sejam números válidos e
        estejam dentro dos limites permitidos
        pelo sistema geográfico
    */

    if (
        !is_finite($lat) || !is_finite($lon) ||
        $lat < -90 || $lat > 90 ||
        $lon < -180 || $lon > 180
    ) {
        http_response_code(400);
        echo json_encode(["erro" => "Coordenadas inválidas."]);
        exit;
    }

    /*
        Select para calcular a distância entre dois 
        pontos na superfídie da Terra, usando a 
        fórmula de Haversine, baseada no cosseno esférico.

        O valor 6371 representa aproximadamente 
        o raio médio da Terra em quilômetros
    */

    $sql = "
        SELECT
            id,
            nome,
            descricao,
            endereco,
            latitude,
            longitude,
            (
                6371 * ACOS(
                    LEAST(1, GREATEST(-1,
                        COS(RADIANS(:lat1)) *
                        COS(RADIANS(latitude)) *
                        COS(RADIANS(longitude) - RADIANS(:lon)) +
                        SIN(RADIANS(:lat2)) *
                        SIN(RADIANS(latitude))
                    ))
                )
            ) AS distancia
        FROM tab_locais
        WHERE ativo = 1
        ORDER BY distancia ASC
        LIMIT 3
    ";

    /*
        Preparar e executar a consulta SQL
    */

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "lat1" => $lat,
        "lat2" => $lat,
        "lon"  => $lon
    ]);

    $locais = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $locais,
        JSON_UNESCAPED_UNICODE
    );