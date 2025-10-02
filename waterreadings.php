<?php
include 'db.php'; // your database connection

$method = $_SERVER['REQUEST_METHOD'];
$currentMonth = date('Y-m');

if ($method === 'GET') {
    // Get houses missing current month and their last reading
    $sql = "
        SELECT h.houseNo, h.HouseOwneId, 
               IFNULL(w.readingUnit, 0) AS openingReadingUnit,
               IFNULL(w.month, '') AS lastReadingMonth
        FROM houses h
        LEFT JOIN (
            SELECT houseNo, readingUnit, month
            FROM waterreadings
            WHERE (houseNo, month) IN (
                SELECT houseNo, MAX(month)
                FROM waterreadings
                GROUP BY houseNo
            )
        ) w ON h.houseNo = w.houseNo
        WHERE h.houseNo NOT IN (
            SELECT houseNo 
            FROM waterreadings 
            WHERE month = '$currentMonth'
        )
        ORDER BY h.houseNo ASC
    ";

    $result = $conn->query($sql);
    $houses = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $houses[] = $row;
        }
        echo json_encode([
            "success" => true,
            "currentMonth" => $currentMonth,
            "data" => $houses
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => $conn->error
        ]);
    }

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    // Expecting input: houseNo, readingUnit, openingReadingUnit, month
    if (!isset($data['houseNo']) || !isset($data['readingUnit']) || !isset($data['openingReadingUnit']) || !isset($data['month'])) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid input. Provide houseNo, readingUnit, openingReadingUnit, and month."
        ]);
        exit;
    }

    $houseNo = $conn->real_escape_string($data['houseNo']);
    $readingUnit = floatval($data['readingUnit']);
    $openingReadingUnit = floatval($data['openingReadingUnit']);
    $month = $conn->real_escape_string($data['month']); // YYYY-MM

    // Check if reading already exists for this house and month
    $checkSql = "SELECT id FROM waterreadings WHERE houseNo='$houseNo' AND month='$month'";
    $checkResult = $conn->query($checkSql);
    if ($checkResult->num_rows > 0) {
        echo json_encode([
            "success" => false,
            "message" => "Reading for house $houseNo already exists for month $month."
        ]);
        exit;
    }

    // Insert new reading
    $insertSql = "
        INSERT INTO waterreadings
            (houseNo, month, openingReadingUnit, readingUnit, source, note, status, created_at)
        VALUES
            ('$houseNo', '$month', $openingReadingUnit, $readingUnit, 'manual', '', 'Pending', NOW())
    ";

    if ($conn->query($insertSql)) {
        echo json_encode([
            "success" => true,
            "message" => "Water reading added successfully for house $houseNo for month $month."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => $conn->error
        ]);
    }

} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
}
?>
