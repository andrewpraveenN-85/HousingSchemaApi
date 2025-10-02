$method = $_SERVER['REQUEST_METHOD'];

if($method === 'GET'){
    $sql = "SELECT houseNo, HouseOwneId, timestamp FROM houses";
    $result = $conn->query($sql);

    if($result){
        $houses = [];
        while($row = $result->fetch_assoc()){
            $houses[] = $row;
        }
        echo json_encode([
            "success" => true,
            "data" => $houses
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => $conn->error
        ]);
    }
} 
