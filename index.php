<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "config.php";

$dados = json_decode(file_get_contents("php://input"), true);

if (!is_array($dados)) {
    $dados = $_POST;
}

$rota = $_GET["rota"] ?? "";
$metodo = $_SERVER["REQUEST_METHOD"];

// CREATE
function createFuncionario($con, $dados) {

    $sql = "INSERT INTO funcionario (nome, cargo, salario)
            VALUES (:nome, :cargo, :salario)";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":nome" => $dados["nome"],
        ":cargo" => $dados["cargo"],
        ":salario" => $dados["salario"]
    ]);

    echo json_encode([
        "mensagem" => "Funcionário cadastrado com sucesso!"
    ]);
}

// READ
function readFuncionario($con) {

    $sql = "SELECT * FROM funcionario";

    $stmt = $con->query($sql);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

// UPDATE
function updateFuncionario($con, $dados) {

    $sql = "UPDATE funcionario
            SET nome = :nome,
                cargo = :cargo,
                salario = :salario
            WHERE id = :id";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":nome" => $dados["nome"],
        ":cargo" => $dados["cargo"],
        ":salario" => $dados["salario"],
        ":id" => $dados["id"]
    ]);

    echo json_encode([
        "mensagem" => "Funcionário atualizado com sucesso!"
    ]);
}

// DELETE
function deleteFuncionario($con, $dados) {

    $sql = "DELETE FROM funcionario WHERE id = :id";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id" => $dados["id"]
    ]);

    echo json_encode([
        "mensagem" => "Funcionário excluído com sucesso!"
    ]);
}


// ROTAS DO FUNCIONARIO
if ($rota === "funcionario") {

    switch ($metodo) {

        case "POST":
            createFuncionario($con, $dados);
            break;

        case "GET":
            readFuncionario($con);
            break;

        case "PUT":
            updateFuncionario($con, $dados);
            break;

        case "DELETE":
            deleteFuncionario($con, $dados);
            break;

        default:
            echo json_encode([
                "erro" => "Método não permitido"
            ]);
            break;
    }

}

?>