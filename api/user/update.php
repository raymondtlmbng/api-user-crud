<?php
header("Content-Type: application/json");
include_once "../../config/database.php";

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)){
    $query = "UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id";
    $stmt = $conn->prepare($query);
    
    $stmt->bindParam(":username", $data->username);
    $stmt->bindParam(":email", $data->email);
    $stmt->bindParam(":password", password_hash($data->password, PASSWORD_DEFAULT));
    $stmt->bindParam(":id", $data->id);

    if($stmt->execute()){
        echo json_encode(["message" => "User updated successfully."]);
    } else {
        echo json_encode(["message" => "Failed to update user."]);
    }
} else {
    echo json_encode(["message" => "Missing user ID."]);
}
?>
