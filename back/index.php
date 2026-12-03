
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once __DIR__ . "/config.php";

$rota = $_GET["rota"] ?? "";
$metodo = $_SERVER["REQUEST_METHOD"];

if ($rota === "teste" && $metodo === "GET") {
    echo json_encode([
        "mensagem" => "Backend CryptoBR funcionando!"
    ]);
    exit;
}

if ($rota === "criptomoedas" && $metodo === "GET") {
    require_once __DIR__ . "/CriptomoedaController.php";
    listarCriptomoedas($pdo);
    exit;
}

if ($rota === "usuarios" && $metodo === "POST") {
    require_once __DIR__ . "/UsuarioController.php";

    $dados = json_decode(file_get_contents("php://input"), true);

    if (!is_array($dados)) {
        http_response_code(400);
        echo json_encode([
            "erro" => "Envie os dados em formato JSON."
        ]);
        exit;
    }

    cadastrarUsuario($pdo, $dados);
    exit;
}

if ($rota === "usuarios" && $metodo === "GET") {
    require_once __DIR__ . "/UsuarioController.php";
    listarUsuarios($pdo);
    exit;
}

http_response_code(404);

echo json_encode([
    "erro" => "Rota não encontrada."
]);
