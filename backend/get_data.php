
<?php

require_once "bdd.php";

$sql = "SELECT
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
ON evaluations.criterion_id = criteria.id";

$result = $conn->query($sql);

$data = $result->fetchAll(PDO::FETCH_ASSOC);


// Organize evaluations into a matrix

$matrices = [];

foreach ($data as $row) {

    $student = $row['student_name'];
    $speciality = $row['speciality_name'];
    $criterion = $row['criterion_name'];

    $matrices[$student][$speciality][$criterion] = [
        'value' => (float) $row['evaluation_value'],
        'type' => $row['criterion_type'],
        'weight' => (float) $row['weight']
    ];
}


// Criteria columns

$criteria = [
    'Programming',
    'Mathematics',
    "Alignment with student's competencies",
    'Career opportunities',
    'Difficulty',
    'Personal interest'
];


// Min-Max Normalization

$normalizedMatrices = [];

foreach ($matrices as $student => $specialities) {

    foreach ($criteria as $criterion) {

        $values = [];

        foreach ($specialities as $speciality => $criterionData) {
            $values[] = $criterionData[$criterion]['value'];
        }

        $min = min($values);
        $max = max($values);

        $firstSpeciality = array_key_first($specialities);

        $type = $specialities[$firstSpeciality][$criterion]['type'];
        $weight = $specialities[$firstSpeciality][$criterion]['weight'];

        foreach ($specialities as $speciality => $criterionData) {

            $value = $criterionData[$criterion]['value'];

            if ($max == $min) {

                $normalizedValue = 1;

            } elseif ($type == 'max') {

                $normalizedValue = ($value - $min) / ($max - $min);

            } else {

                $normalizedValue = ($max - $value) / ($max - $min);

            }

            $normalizedMatrices[$student][$speciality][$criterion] = [
                'value' => $normalizedValue,
                'weight' => $weight
            ];
        }
    }
}


// Weighted Sum Model (WSM)

$scores = [];

foreach ($normalizedMatrices as $student => $specialities) {

    foreach ($specialities as $speciality => $criterionData) {

        $totalScore = 0;

        foreach ($criteria as $criterion) {

            $normalizedValue = $criterionData[$criterion]['value'];
            $weight = $criterionData[$criterion]['weight'];

            $totalScore += $normalizedValue * $weight;
        }

        $scores[$student][$speciality] = $totalScore;
    }
}


// Ranking

foreach ($scores as $student => $studentScores) {

    arsort($studentScores);

    echo "<h2>Results for: " . htmlspecialchars($student) . "</h2>";

    echo "<table border='1' cellpadding='8'>";

    echo "<tr>
            <th>Rank</th>
            <th>Speciality</th>
            <th>WSM Score</th>
          </tr>";

    $rank = 0;
    $position = 0;
    $previousScore = null;

    foreach ($studentScores as $speciality => $score) {

        $position++;

        if (
            $previousScore === null ||
            abs($score - $previousScore) > 0.000000001
        ) {
            $rank = $position;
        }

        echo "<tr>";

        echo "<td>" . $rank . "</td>";

        echo "<td>" . htmlspecialchars($speciality) . "</td>";

        echo "<td>" . number_format($score, 4) . "</td>";

        echo "</tr>";

        $previousScore = $score;
    }

    echo "</table><br>";
}

?>

