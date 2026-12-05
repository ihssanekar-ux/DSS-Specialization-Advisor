
<?php

require_once __DIR__ . "/../bdd.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    $method = $_SERVER["REQUEST_METHOD"];

    // READ: Get all students
    if ($method === "GET") {

        $sql = "SELECT id, student_number, full_name, email
                FROM students
                ORDER BY id";

        $result = $conn->query($sql);

        echo json_encode(
            $result->fetchAll(PDO::FETCH_ASSOC),
            JSON_UNESCAPED_UNICODE
        );

    }

    // CREATE: Add a new student
    elseif ($method === "POST") {

        $data = json_decode(file_get_contents("php://input"), true);

        $studentNumber = trim($data["student_number"] ?? "");
        $fullName = trim($data["full_name"] ?? "");
        $email = trim($data["email"] ?? "");

        if ($studentNumber === "" || $fullName === "") {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Student number and full name are required."
            ]);
            exit;
        }

        $sql = "INSERT INTO students (student_number, full_name, email)
                VALUES (:number, :name, :email)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":number" => $studentNumber,
            ":name" => $fullName,
            ":email" => $email !== "" ? $email : null
        ]);

        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "Student added successfully.",
            "id" => $conn->lastInsertId()
        ]);

    }

    // UPDATE: Edit an existing student
    elseif ($method === "PUT") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $studentNumber = trim($data["student_number"] ?? "");
        $fullName = trim($data["full_name"] ?? "");
        $email = trim($data["email"] ?? "");

        if (!$id || $studentNumber === "" || $fullName === "") {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Valid ID, student number and full name are required."
            ]);
            exit;
        }

        $sql = "UPDATE students
                SET student_number = :number,
                    full_name = :name,
                    email = :email
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":number" => $studentNumber,
            ":name" => $fullName,
            ":email" => $email !== "" ? $email : null,
            ":id" => $id
        ]);

        if ($stmt->rowCount() === 0) {

            $check = $conn->prepare("SELECT id FROM students WHERE id = ?");
            $check->execute([$id]);

            if (!$check->fetch()) {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "Student not found."
                ]);
                exit;
            }
        }

        echo json_encode([
            "success" => true,
            "message" => "Student updated successfully."
        ]);

    }

    // DELETE: Remove a student
    elseif ($method === "DELETE") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "A valid student ID is required."
            ]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Student not found."
            ]);
            exit;
        }

        echo json_encode([
            "success" => true,
            "message" => "Student deleted successfully."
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
        ? "Student number already exists."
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
