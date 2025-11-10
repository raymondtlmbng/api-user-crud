<?php
header("Content-Type: application/json");
include_once "../../config/database.php";

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->email) && !empty($data->password)){
    $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $conn->prepare($query);
    
    $stmt->bindParam(":username", $data->username);
    $stmt->bindParam(":email", $data->email);
    $hashedPassword = password_hash($data->password, PASSWORD_DEFAULT);
    $stmt->bindParam(":password", $hashedPassword);


    if($stmt->execute()){
        echo json_encode(["message" => "User created successfully."]);
    } else {
        echo json_encode(["message" => "Failed to create user."]);
    }
} else {
    echo json_encode(["message" => "Incomplete data."]);
}
?>
