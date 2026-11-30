<?php

require_once "../bdd.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    $sql = "SELECT
                id,
                student_number,
                full_name
            FROM students
            ORDER BY id";

    $result = $conn->query($sql);

    $students = $result->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $students,
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to load students."
    ]);

}

?>
