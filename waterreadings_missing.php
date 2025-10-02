<?php
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if($method === 'GET'){
    // The month to check
    $month = $_GET['month'] ?? date('Y-m'); // default to current month

    // Get all houses that do NOT have a reading for this month
    $sql = "SELECT h.houseNo, h.HouseOwneId
            FROM houses h
            LEFT JOIN waterreadings w
            ON h.houseNo = w.houseNo AND w.month = '$month'
            WHERE w.id IS NULL
            ORDER BY h.houseNo ASC";

    $result = $conn->query($sql);

    $houses_missing = [];
    if($result){
        while($row = $result->fetch_assoc()){
            $houses_missing[] = $row;
        }
        echo json_encode([
            "success" => true,
            "month" => $month,
            "data" => $houses_missing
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
