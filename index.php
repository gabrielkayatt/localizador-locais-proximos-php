<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locais próximos</title>
    <!-- CSS do Leaflet -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #333;
        }
        header {
            background: #2074bdff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        main {
            max-width: 1100px;
            margin: 20px auto;
            padding: 0 15px;
        }
        #status {
            padding: 12px;
            margin-bottom: 15px;
            background: white;
            border-radius: 6px;
            border-left: 4px solid #2074bdff;
            box-shadow: 2px 2px 8px #AAA;
        }
        #mapa {
            height: 450px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        h2 {
            margin-top: 25px;
        }
        .local {
            width: 48%;
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 6px;
            border-left: 4px solid #2074bdff;
            box-shadow: 2px 2px 8px #AAA;
            float: left;
            margin: 1%;
        }
        .local h3 {
            margin: 0 0 8px;
        }
        .distancia {
            color: #2074bdff;
            font-weight: bold;
        }
        .voltar{
            color: #FFF;
            text-decoration: none;
        }
        .voltar:hover{
            text-decoration: underline;
        }
    </style>
</head>
<body>
<header>
    <h1>Locais próximos de você</h1>
    <p>Encontre os três locais mais próximos</p>
    <p><a href="https://shefarol.com.br/php" class="voltar">Voltar</a></p>
</header>
<main>
    <div id="status" role="status" aria-live="polite">
        Aguardando autorização para acessar sua localização...
    </div>

    <div id="mapa" aria-label="Mapa dos locais próximos"></div>

    <h2>Locais encontrados</h2>
    <div id="lista"></div>
    
</main>
<!-- JavaScript do Leaflet -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const status = document.getElementById("status");
    const lista = document.getElementById("lista");

    /* 
        Inicializa o mapa com uma posição padrão.
        Av Paulista - MASP
    */

    const mapa = L.map("mapa").setView(
        [-23.5614, -46.6559], 13
    );

    // Adiciona o mapa-base do OpenStreetMap.
    L.tileLayer(
        "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
        {
            attribution: "&copy; OpenStreetMap contributors",
            maxZoom: 19
        }
    ).addTo(mapa);

    // Ícone que representa o usuário.
    const iconeUsuario = L.divIcon({
        className: "",
        html: '<div style="background:#F00; width:18px; height:18px; border:3px solid #FFF; border-radius:50%; box-shadow:0 0 5px #000"></div>',
        iconSize: [18, 18],
        iconAnchor: [9, 9]
    });

    // Solicita a localização ao navegador.
    function localizarUsuario() {

        if (!navigator.geolocation) {
            status.textContent =
                "Seu navegador não oferece suporte à geolocalização.";
            return;
        }

        status.textContent =
            "Solicitando sua localização...";

        navigator.geolocation.getCurrentPosition(
            carregarLocais,
            erroLocalizacao,
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 60000
            }
        );
    }

    // Executada quando a localização é obtida.
    async function carregarLocais(posicao) {

        const latitude = posicao.coords.latitude;
        const longitude = posicao.coords.longitude;
        const mostraLocal = document.getElementById('mostraLocal');

        // Mostra sua localização e o zoom
        mapa.setView([latitude, longitude], 13);

        L.marker([latitude, longitude], {
            icon: iconeUsuario
        })
        .addTo(mapa)
        .bindPopup("Você está aqui")
        .openPopup();

        status.textContent =
            "Buscando os três locais mais próximos...";

        try {

            const resposta = await fetch(
                "buscar_locais.php",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        latitude: latitude,
                        longitude: longitude
                    })
                }
            );

            if (!resposta.ok) {
                throw new Error("Falha na consulta.");
            }

            const locais = await resposta.json();

            if (!Array.isArray(locais)) {
                throw new Error("Resposta inválida do servidor.");
            }

            if (locais.length === 0) {
                status.textContent =
                    "Nenhum local ativo foi encontrado.";
                lista.textContent =
                    "Não há locais cadastrados para exibição.";
                return;
            }

            const pontos = [
                [latitude, longitude]
            ];

            locais.forEach(function(local) {

                const lat = Number(local.latitude);
                const lon = Number(local.longitude);
                const distancia = Number(local.distancia);

                if (
                    !Number.isFinite(lat) ||
                    !Number.isFinite(lon) ||
                    !Number.isFinite(distancia)
                ) {
                    return;
                }

                pontos.push([lat, lon]);

                // Cria o marcador do local.
                L.marker([lat, lon])
                    .addTo(mapa)
                    .bindPopup(
                        "<strong>" + escaparHTML(local.nome) +
                        "</strong><br>" +
                        escaparHTML(local.endereco || "")
                    );

                // Cria o cartão na lista.
                const cartao = document.createElement("article");
                cartao.className = "local";

                const titulo = document.createElement("h3");
                titulo.textContent = local.nome;

                const descricao = document.createElement("p");
                descricao.textContent = local.descricao || "";

                const endereco = document.createElement("p");
                endereco.textContent =
                    "Endereço: " + (local.endereco || "Não informado");

                const distanciaTexto = document.createElement("p");
                distanciaTexto.className = "distancia";
                distanciaTexto.textContent =
                    "Distância em linha reta: " +
                    distancia.toLocaleString("pt-BR", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + " km";

                cartao.append(
                    titulo,
                    descricao,
                    endereco,
                    distanciaTexto
                );

                lista.appendChild(cartao);
            });

            status.innerHTML =
                "<b>Sua localização:</b><br>" +
                "<br><b>latitude:</b> " + latitude + 
                "<br><b>longitude:</b> " + longitude +
                "<br><br>" +
                locais.length + " local(is) mais próximo(s) encontrado(s).";

            // Ajusta o zoom para mostrar todos os pontos.
            mapa.fitBounds(pontos, {
                padding: [30, 30],
                maxZoom: 16
            });

        } catch (erro) {
            console.error(erro);

            status.textContent =
                "Não foi possível consultar os locais. Verifique o servidor.";
        }
    }

    // Evita inserir texto recebido do banco como HTML.
    function escaparHTML(texto) {
        return String(texto).replace(/[&<>"']/g, function(caractere) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;"
            }[caractere];
        });
    }

    // Trata erros da geolocalização.
    function erroLocalizacao(erro) {

        const mensagens = {
            1: "Você não autorizou o acesso à localização.",
            2: "Não foi possível determinar sua localização.",
            3: "O tempo para obter sua localização expirou."
        };

        status.textContent =
            mensagens[erro.code] ||
            "Ocorreu um erro ao obter sua localização.";
    }

    // Inicia o processo ao abrir a página.
    localizarUsuario();
</script>
</body>
</html>