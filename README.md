# Localizador de Locais Próximos (PHP + MySQL Haversine + Leaflet)

Aplicação web full-stack que obtém a **geolocalização do usuário** no navegador, envia as coordenadas para uma API em **PHP/PDO**, calcula a distância real até pontos cadastrados no **MySQL** via **fórmula de Haversine** e exibe os **3 locais mais próximos** em um mapa interativo **Leaflet + OpenStreetMap**.

## Principais Recursos

- Captura de latitude e longitude com **Geolocation API** do navegador
- Comunicação assíncrona front-end ↔ back-end via `fetch()` com JSON
- Validação rigorosa de entrada (tipos numéricos, finitos e limites geográficos `[-90, 90]` e `[-180, 180]`)
- Cálculo de distância em linha reta (em km) diretamente no MySQL usando a **fórmula de Haversine** com *prepared statements*
- Mapa interativo com **Leaflet** e camadas **OpenStreetMap**, marcadores personalizados e ajuste automático de enquadramento
- Prevenção de XSS na renderização dinâmica dos cards e popups (`escaparHTML`)

## Tecnologias Utilizadas

- PHP 8+ (PDO, JSON API)
- MySQL / MariaDB
- HTML5, CSS3 e JavaScript (ES6+, Fetch API, Geolocation API)
- Leaflet.js + OpenStreetMap

## Pré-requisitos

- PHP 8.0+ com extensão `pdo_mysql`
- Servidor MySQL ou MariaDB
- Navegador moderno (a Geolocation API funciona em `localhost` ou via HTTPS)

## Como Configurar o Banco de Dados e Executar

1. **Crie o banco e importe a tabela:**
   - Crie um banco de dados no MySQL (ex.: `localizador`).
   - Importe o script [`tab_locais.sql`](./tab_locais.sql), que cria a tabela `tab_locais` e insere 6 pontos de atendimento de exemplo em São Paulo (Av. Paulista e Vila Prudente).

2. **Configure a conexão:**
   - Copie `conexao.example.php` para `conexao.php`.
   - Atualize `$host`, `$banco`, `$usuario` e `$senha` com suas credenciais locais.
   - *Observação:* `conexao.php` está no `.gitignore` para evitar versionamento de credenciais.

3. **Execute localmente:**
   ```bash
   php -S localhost:8000
   ```
   - Abra `http://localhost:8000` e autorize o acesso à sua localização no navegador.

## Estrutura do Projeto

```text
busca-endereco/
├── buscar_locais.php     # Endpoint JSON que valida coordenadas e calcula Haversine
├── conexao.example.php   # Modelo de conexão PDO (copie para conexao.php)
├── index.php             # Interface web com Leaflet e Geolocation API
└── tab_locais.sql        # Script SQL com tabela e pontos de exemplo
```

## Licença

Projeto desenvolvido para fins de estudo e portfólio.
