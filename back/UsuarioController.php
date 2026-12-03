
<?php

function cadastrarUsuario($pdo, $dados) {

    $campos = [
        "nome", "email", "telefone", "cpf", "cep",
        "estado", "cidade", "rua", "bairro", "numero"
    ];

    foreach ($campos as $campo) {
        if (empty($dados[$campo])) {
            http_response_code(400);
            echo json_encode(["erro" => "Preencha o campo: " . $campo]);
            return;
        }
    }

    if (!filter_var($dados["email"], FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["erro" => "E-mail inválido"]);
        return;
    }

    if (!preg_match("/^[0-9]{11}$/", $dados["cpf"])) {
        http_response_code(400);
        echo json_encode(["erro" => "CPF deve conter 11 números"]);
        return;
    }

    if (!preg_match("/^[0-9]{8}$/", $dados["cep"])) {
        http_response_code(400);
        echo json_encode(["erro" => "CEP deve conter 8 números"]);
        return;
    }

    try {
        $pdo->beginTransaction();

        $sql = "INSERT INTO usuarios
        (nome, email, telefone, cpf, cep, estado, cidade,
        rua, bairro, numero, email_confirmado, status)
        VALUES
        (:nome, :email, :telefone, :cpf, :cep, :estado, :cidade,
        :rua, :bairro, :numero, 0, 'pendente')";

        $consulta = $pdo->prepare($sql);

        $consulta->execute([
            ":nome" => $dados["nome"],
            ":email" => $dados["email"],
            ":telefone" => $dados["telefone"],
            ":cpf" => $dados["cpf"],
            ":cep" => $dados["cep"],
            ":estado" => $dados["estado"],
            ":cidade" => $dados["cidade"],
            ":rua" => $dados["rua"],
            ":bairro" => $dados["bairro"],
            ":numero" => $dados["numero"]
        ]);

        $id = $pdo->lastInsertId();

        $sqlConta = "INSERT INTO contas (usuario_id, moeda, saldo)
                     VALUES (:usuario_id, 'BRL', 0)";

        $conta = $pdo->prepare($sqlConta);
        $conta->execute([":usuario_id" => $id]);

        $pdo->commit();

        http_response_code(201);

        echo json_encode([
            "mensagem" => "Usuário cadastrado com sucesso!",
            "id" => $id,
            "status" => "pendente"
        ]);

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if ($e->getCode() == "23000") {
            http_response_code(409);
            echo json_encode([
                "erro" => "E-mail ou CPF já cadastrado"
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                "erro" => "Erro ao cadastrar usuário"
            ]);
        }
    }
}


function listarUsuarios($pdo) {

    try {
        $sql = "SELECT
                    id,
                    nome,
                    email,
                    telefone,
                    cidade,
                    estado,
                    email_confirmado,
                    status,
                    data_cadastro
                FROM usuarios
                ORDER BY id DESC";

        $consulta = $pdo->query($sql);

        echo json_encode($consulta->fetchAll());

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            "erro" => "Erro ao consultar usuários"
        ]);
    }
}
