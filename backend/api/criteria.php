
<?php

require_once __DIR__ . "/../bdd.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    $method = $_SERVER["REQUEST_METHOD"];

    // READ: Get all criteria
    if ($method === "GET") {

        $sql = "SELECT id, name, criterion_type, weight
                FROM criteria
                ORDER BY id";

        $result = $conn->query($sql);

        echo json_encode(
            $result->fetchAll(PDO::FETCH_ASSOC),
            JSON_UNESCAPED_UNICODE
        );

    }

    // CREATE: Add a new criterion
    elseif ($method === "POST") {

        $data = json_decode(file_get_contents("php://input"), true);

        $name = trim($data["name"] ?? "");
        $type = trim($data["criterion_type"] ?? "");
        $weight = $data["weight"] ?? null;

        if (
            $name === "" ||
            !in_array($type, ["max", "min"], true) ||
            !is_numeric($weight) ||
            (float)$weight <= 0 ||
            (float)$weight > 1
        ) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Valid name, criterion type (max/min), and weight (0-1) are required."
            ]);
            exit;
        }

        $sql = "INSERT INTO criteria (name, criterion_type, weight)
                VALUES (:name, :type, :weight)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":type" => $type,
            ":weight" => (float)$weight
        ]);

        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "Criterion added successfully.",
            "id" => $conn->lastInsertId()
        ]);

    }

    // UPDATE: Edit an existing criterion
    elseif ($method === "PUT") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $name = trim($data["name"] ?? "");
        $type = trim($data["criterion_type"] ?? "");
        $weight = $data["weight"] ?? null;

        if (
            !$id ||
            $name === "" ||
            !in_array($type, ["max", "min"], true) ||
            !is_numeric($weight) ||
            (float)$weight <= 0 ||
            (float)$weight > 1
        ) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Valid ID, name, criterion type (max/min), and weight (0-1) are required."
            ]);
            exit;
        }

        $sql = "UPDATE criteria
                SET name = :name,
                    criterion_type = :type,
                    weight = :weight
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":type" => $type,
            ":weight" => (float)$weight,
            ":id" => $id
        ]);

        if ($stmt->rowCount() === 0) {

            $check = $conn->prepare(
                "SELECT id FROM criteria WHERE id = ?"
            );
            $check->execute([$id]);

            if (!$check->fetch()) {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "Criterion not found."
                ]);
                exit;
            }
        }

        echo json_encode([
            "success" => true,
            "message" => "Criterion updated successfully."
        ]);

    }

    // DELETE: Remove a criterion
    elseif ($method === "DELETE") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "A valid criterion ID is required."
            ]);
            exit;
        }

        $stmt = $conn->prepare(
            "DELETE FROM criteria WHERE id = ?"
        );

        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Criterion not found."
            ]);
            exit;
        }

        echo json_encode([
            "success" => true,
            "message" => "Criterion deleted successfully."
        ]);

    }

    else {

        http_response_code(405);

        echo json_encode([
            "success" => false,
            "message" => "Method not allowed."
        ]);

    }

} catch (PDOException $e) {

    http_response_code(500);

    $message = $e->getCode() === "23000"
        ? "This criterion already exists or is linked to existing data."
        : "Database operation failed.";

    echo json_encode([
        "success" => false,
        "message" => $message
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "An unexpected error occurred."
    ]);

}

?>
