
<?php

require_once "../bdd.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    // Get student ID

    $studentId = filter_input(INPUT_GET, 'student_id', FILTER_VALIDATE_INT);

    if (!$studentId || $studentId <= 0) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Invalid student ID."
        ]);

        exit;
    }


    // Get student information and evaluations

    $sql = "SELECT
                students.id AS student_id,
                students.student_number,
                students.full_name AS student_name,
                specialities.name AS speciality_name,
                criteria.name AS criterion_name,
                criteria.criterion_type,
                criteria.weight,
                evaluations.value AS evaluation_value

            FROM evaluations

            INNER JOIN students
            ON evaluations.student_id = students.id

            INNER JOIN specialities
            ON evaluations.speciality_id = specialities.id

            INNER JOIN criteria
            ON evaluations.criterion_id = criteria.id

            WHERE students.id = :student_id

            ORDER BY specialities.id, criteria.id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':student_id' => $studentId
    ]);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // Check if student has evaluations

    if (empty($data)) {

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "No results found for this student."
        ]);

        exit;
    }


    // Get student information

    $student = [
        "id" => (int) $data[0]['student_id'],
        "student_number" => $data[0]['student_number'],
        "full_name" => $data[0]['student_name']
    ];


    // Organize evaluations into a matrix

    $matrices = [];

    $criteria = [];

    foreach ($data as $row) {

        $speciality = $row['speciality_name'];
        $criterion = $row['criterion_name'];

        if (!in_array($criterion, $criteria, true)) {
            $criteria[] = $criterion;
        }

        $matrices[$speciality][$criterion] = [
            'value' => (float) $row['evaluation_value'],
            'type' => $row['criterion_type'],
            'weight' => (float) $row['weight']
        ];
    }


    // Min-Max Normalization

    $normalizedMatrices = [];

    foreach ($criteria as $criterion) {

        $values = [];

        foreach ($matrices as $speciality => $criterionData) {

            if (!isset($criterionData[$criterion])) {
                throw new Exception("Missing evaluation for criterion: " . $criterion);
            }

            $values[] = $criterionData[$criterion]['value'];
        }

        $min = min($values);
        $max = max($values);

        $firstSpeciality = array_key_first($matrices);

        $type = $matrices[$firstSpeciality][$criterion]['type'];
        $weight = $matrices[$firstSpeciality][$criterion]['weight'];


        // Normalize each speciality

        foreach ($matrices as $speciality => $criterionData) {

            $value = $criterionData[$criterion]['value'];

            if ($max == $min) {

                $normalizedValue = 1;

            } elseif ($type == 'max') {

                $normalizedValue = ($value - $min) / ($max - $min);

            } else {

                $normalizedValue = ($max - $value) / ($max - $min);

            }

            $normalizedMatrices[$speciality][$criterion] = [
                'value' => $normalizedValue,
                'weight' => $weight
            ];
        }
    }


    // Weighted Sum Model (WSM)

    $scores = [];

    foreach ($normalizedMatrices as $speciality => $criterionData) {

        $totalScore = 0;

        foreach ($criteria as $criterion) {

            $normalizedValue = $criterionData[$criterion]['value'];
            $weight = $criterionData[$criterion]['weight'];

            $totalScore += $normalizedValue * $weight;
        }

        $scores[$speciality] = $totalScore;
    }


    // Sort scores from highest to lowest

    arsort($scores);


    // Build ranking with tie handling

    $ranking = [];

    $rank = 0;
    $position = 0;
    $previousScore = null;

    foreach ($scores as $speciality => $score) {

        $position++;

        if (
            $previousScore === null ||
            abs($score - $previousScore) > 0.000000001
        ) {
            $rank = $position;
        }

        $ranking[] = [
            "rank" => $rank,
            "speciality" => $speciality,
            "score" => $score
        ];

        $previousScore = $score;
    }


    // Get recommendation

    $recommendation = [
        "speciality" => $ranking[0]['speciality'],
        "score" => $ranking[0]['score']
    ];


    // Return JSON response

    echo json_encode([
        "success" => true,
        "student" => $student,
        "recommendation" => $recommendation,
        "ranking" => $ranking
    ], JSON_UNESCAPED_UNICODE);


} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "An error occurred while calculating results."
    ], JSON_UNESCAPED_UNICODE);

}

?>
