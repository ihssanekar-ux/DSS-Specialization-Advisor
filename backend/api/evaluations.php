
<?php

require_once __DIR__ . "/../bdd.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    $method = $_SERVER["REQUEST_METHOD"];

    // READ: Get evaluations
    if ($method === "GET") {

        $sql = "SELECT
                    evaluations.id,
                    evaluations.student_id,
                    students.full_name AS student_name,
                    evaluations.speciality_id,
                    specialities.name AS speciality_name,
                    evaluations.criterion_id,
                    criteria.name AS criterion_name,
                    evaluations.value
                FROM evaluations
                INNER JOIN students
                    ON evaluations.student_id = students.id
                INNER JOIN specialities
                    ON evaluations.speciality_id = specialities.id
                INNER JOIN criteria
                    ON evaluations.criterion_id = criteria.id
                ORDER BY evaluations.id";

        $result = $conn->query($sql);

        echo json_encode(
            $result->fetchAll(PDO::FETCH_ASSOC),
            JSON_UNESCAPED_UNICODE
        );

    }

    // CREATE: Add an evaluation
    elseif ($method === "POST") {

        $data = json_decode(file_get_contents("php://input"), true);

        $studentId = filter_var($data["student_id"] ?? null, FILTER_VALIDATE_INT);
        $specialityId = filter_var($data["speciality_id"] ?? null, FILTER_VALIDATE_INT);
        $criterionId = filter_var($data["criterion_id"] ?? null, FILTER_VALIDATE_INT);
        $value = $data["value"] ?? null;

        if (
            !$studentId ||
            !$specialityId ||
            !$criterionId ||
            !is_numeric($value) ||
            (float)$value < 1 ||
            (float)$value > 10
        ) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Valid student, speciality, criterion IDs and a value between 1 and 10 are required."
            ]);
            exit;
        }

        $sql = "INSERT INTO evaluations
                    (student_id, speciality_id, criterion_id, value)
                VALUES
                    (:student, :speciality, :criterion, :value)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":student" => $studentId,
            ":speciality" => $specialityId,
            ":criterion" => $criterionId,
            ":value" => (float)$value
        ]);

        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "Evaluation added successfully.",
            "id" => $conn->lastInsertId()
        ]);

    }

    // UPDATE: Edit an evaluation
    elseif ($method === "PUT") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $studentId = filter_var($data["student_id"] ?? null, FILTER_VALIDATE_INT);
        $specialityId = filter_var($data["speciality_id"] ?? null, FILTER_VALIDATE_INT);
        $criterionId = filter_var($data["criterion_id"] ?? null, FILTER_VALIDATE_INT);
        $value = $data["value"] ?? null;

        if (
            !$id ||
            !$studentId ||
            !$specialityId ||
            !$criterionId ||
            !is_numeric($value) ||
            (float)$value < 1 ||
            (float)$value > 10
        ) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Valid IDs and an evaluation value between 1 and 10 are required."
            ]);
            exit;
        }

        $sql = "UPDATE evaluations
                SET student_id = :student,
                    speciality_id = :speciality,
                    criterion_id = :criterion,
                    value = :value
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":student" => $studentId,
            ":speciality" => $specialityId,
            ":criterion" => $criterionId,
            ":value" => (float)$value,
            ":id" => $id
        ]);

        if ($stmt->rowCount() === 0) {

            $check = $conn->prepare(
                "SELECT id FROM evaluations WHERE id = ?"
            );
            $check->execute([$id]);

            if (!$check->fetch()) {
                http_response_code(404);
                echo json_encode([
                    "success" => false,
                    "message" => "Evaluation not found."
                ]);
                exit;
            }
        }

        echo json_encode([
            "success" => true,
            "message" => "Evaluation updated successfully."
        ]);

    }

    // DELETE: Remove an evaluation
    elseif ($method === "DELETE") {

        $data = json_decode(file_get_contents("php://input"), true);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "A valid evaluation ID is required."
            ]);
            exit;
        }

        $stmt = $conn->prepare(
            "DELETE FROM evaluations WHERE id = ?"
        );

        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Evaluation not found."
            ]);
            exit;
        }

        echo json_encode([
            "success" => true,
            "message" => "Evaluation deleted successfully."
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
        ? "Duplicate evaluation or invalid linked record."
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
