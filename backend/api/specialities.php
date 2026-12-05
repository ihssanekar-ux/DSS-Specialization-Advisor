
<?php

require_once __DIR__ . "/../bdd.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    $method = $_SERVER["REQUEST_METHOD"];

    // READ: Get all specialities
    if ($method === "GET") {

        $sql = "SELECT id, name, description
                FROM specialities
                ORDER BY id";

        $result = $conn->query($sql);

        echo json_encode(
            $result->fetchAll(PDO::FETCH_ASSOC),
            JSON_UNESCAPED_UNICODE
        );

    }

    // CREATE: Add a new speciality
    elseif ($method === "POST") {

        $data = json_decode(file_get_contents("php://input"), true);

        $name = trim($data["name"] ?? "");
        $description = trim($data["description"] ?? "");

        if ($name === "") {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Speciality name is required."
            ]);
            exit;
        }

        $sql = "INSERT INTO specialities (name, description)
                VALUES (:name, :description)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":description" => $description !== "" ? $description : null
        ]);

        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "Speciality added successfully.",
            "id" => $conn->lastInsertId()
        ]);

    }

    // UPDATE: Edit an existing speciality
    elseif ($method === "PUT") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $name = trim($data["name"] ?? "");
        $description = trim($data["description"] ?? "");

        if (!$id || $name === "") {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Valid ID and speciality name are required."
            ]);
            exit;
        }

        $sql = "UPDATE specialities
                SET name = :name,
                    description = :description
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":description" => $description !== "" ? $description : null,
            ":id" => $id
        ]);

        if ($stmt->rowCount() === 0) {

            $check = $conn->prepare(
                "SELECT id FROM specialities WHERE id = ?"
            );
            $check->execute([$id]);

            if (!$check->fetch()) {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "Speciality not found."
                ]);
                exit;
            }
        }

        echo json_encode([
            "success" => true,
            "message" => "Speciality updated successfully."
        ]);

    }

    // DELETE: Remove a speciality
    elseif ($method === "DELETE") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "A valid speciality ID is required."
            ]);
            exit;
        }

        $stmt = $conn->prepare(
            "DELETE FROM specialities WHERE id = ?"
        );

        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Speciality not found."
            ]);
            exit;
        }

        echo json_encode([
            "success" => true,
            "message" => "Speciality deleted successfully."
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
        ? "This speciality already exists or is linked to existing data."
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
